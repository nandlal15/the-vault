<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SubscriptionPayment;
use App\Models\SubscriptionPlan;
use App\Exports\SubscriberExport;
use Yajra\DataTables\Facades\DataTables;
use Validator;
use DB;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class SubscriberController extends Controller
{
    /**
     * Display subscriber list
     */
    public function index(Request $request)
    {
        $title = 'Subscribers';
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];

        // Plan breakdown: by plan name with monthly/annual counts and prices
        $breakdownRaw = SubscriptionPayment::select(
            'subscription_plans.name',
            'subscription_plans.duration',
            'subscription_plans.amount',
            DB::raw('COUNT(DISTINCT subscription_payments.user_id) as cnt')
        )
        ->join('subscription_plans', 'subscription_plans.plan_id', '=', 'subscription_payments.plan_id')
        ->where('subscription_payments.status', 1)
        ->where('subscription_payments.end_date', '>=', Carbon::now()->format('Y-m-d'))
        ->groupBy('subscription_plans.name', 'subscription_plans.duration', 'subscription_plans.amount')
        ->get();            

        $byName = [];
        foreach ($breakdownRaw as $row) {
            $name = $row->name;
            if (!isset($byName[$name])) {
                $byName[$name] = [
                    'name' => $name,
                    'monthly_count' => 0,
                    'annual_count' => 0,
                    'monthly_price' => null,
                    'annual_price' => null,
                ];
            }
            $dur = $row->duration;
            if ($dur === 'month') {
                $byName[$name]['monthly_count'] = (int) $row->cnt;
                $byName[$name]['monthly_price'] = $row->amount;
            } elseif ($dur === 'year') {
                $byName[$name]['annual_count'] = (int) $row->cnt;
                $byName[$name]['annual_price'] = $row->amount;
            }
        }
        $planBreakdown = array_values($byName);

        // If no active subscribers by plan, show all plans with zero counts (so UI section is visible)
        if (empty($planBreakdown)) {
            $allPlans = SubscriptionPlan::select('name', 'duration', 'amount')
                ->whereIn('duration', ['month', 'year'])
                ->orderBy('name')
                ->get();
            $byName = [];
            foreach ($allPlans as $row) {
                $name = $row->name;
                if (!isset($byName[$name])) {
                    $byName[$name] = [
                        'name' => $name,
                        'monthly_count' => 0,
                        'annual_count' => 0,
                        'monthly_price' => null,
                        'annual_price' => null,
                    ];
                }
                if ($row->duration === 'month') {
                    $byName[$name]['monthly_price'] = $row->amount;
                } elseif ($row->duration === 'year') {
                    $byName[$name]['annual_price'] = $row->amount;
                }
            }
            $planBreakdown = array_values($byName);
        }

          
        $totalActiveSubscriptions = SubscriptionPayment::where('status', 1)
            ->where('end_date', '>=', Carbon::now()->format('Y-m-d'))
            ->distinct('user_id')
            ->count('user_id');

        // Total subscribers = distinct users with at least one subscription payment
        $totalSubscribers = User::where('is_premium', 1)
            ->whereHas('subscriptionPayments')
            ->count();

        if ($request->ajax()) {
            try {
                $planStatus = $request->input('plan_status', '');
                $today = Carbon::now()->format('Y-m-d');              


                // Filter by user's *latest* subscription payment only
                $latestPaymentSubquery = 'subscription_payments.id = (
                    SELECT MAX(sp2.id) FROM subscription_payments sp2
                    WHERE sp2.user_id = subscription_payments.user_id
                )';

                $query = User::where('is_premium', 1)
                ->whereHas('subscriptionPayments', function($q) use ($planStatus, $today, $latestPaymentSubquery) {
                    $q->whereRaw($latestPaymentSubquery);
                    if ($planStatus == 'active' || $planStatus == 'renewed') {
                        $q->where('subscription_payments.status', 1)
                            ->where('subscription_payments.end_date', '>=', $today);
                    } elseif ($planStatus == 'expired' || $planStatus == 'cancelled') {
                        $q->where(function($subQ) use ($today) {
                            $subQ->where('subscription_payments.status', 0)
                                ->orWhere('subscription_payments.end_date', '<', $today);
                        });
                    }
                })
                ->with([
                    'plans',
                    'subscriptionPayments' => function ($q) {
                        $q->orderBy('id', 'desc')->limit(1)->with('plan');
                    },
                ]);

                // dd($query->get()->toArray());

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('plan_name', function ($row) {                        
                        $payment = $row->subscriptionPayments->first();
                        if ($payment && $payment->plan) {
                            return $payment->plan->name ?? 'N/A';
                        }
                        return $row->plans->name ?? 'N/A';
                    })
                    ->addColumn('billing_frequency', function ($row) {
                        $payment = $row->subscriptionPayments->first();
                        if ($payment && $payment->plan) {
                            $d = $payment->plan->duration ?? null;
                            if($d === 'year') {
                                return 'Annually';
                            } else if($d === 'month') {
                                return 'Monthly';
                            }
                            else {
                                return ucfirst($d ?? 'N/A');
                            }
                        }
                        return 'N/A';
                    })
                    ->addColumn('amount', function ($row) {
                        $payment = $row->subscriptionPayments->first();
                        return $payment ? '$' . number_format($payment->amount, 2) : 'N/A';
                    })
                    ->addColumn('start_date', function ($row) {
                        $payment = $row->subscriptionPayments->first();
                        return $payment && $payment->start_date ? Carbon::parse($payment->start_date)->format('m-d-Y') : 'N/A';
                    })
                    ->addColumn('end_date', function ($row) {
                        $payment = $row->subscriptionPayments->first();
                        return $payment && $payment->end_date ? Carbon::parse($payment->end_date)->format('m-d-Y') : 'N/A';
                    })
                    ->addColumn('active_status', function ($row) {
                        $payment = $row->subscriptionPayments->first();
                        $today = Carbon::now()->format('Y-m-d');
                        $endDateFormatted = $payment && $payment->end_date
                            ? Carbon::parse($payment->end_date)->format('M d, Y')
                            : '';

                        if ($payment) {
                            $endDate = $payment->end_date
                                ? Carbon::parse($payment->end_date)->format('Y-m-d')
                                : null;
                            $isActive = (int) $payment->status === 1 && $endDate && $endDate >= $today;
                            $title = $endDateFormatted ? 'End date: ' . $endDateFormatted : '';
                            if ($isActive) {
                                return '<span class="badge badge-success subscriber-status-badge" title="' . e($title) . '">Active</span>';
                            }
                            return '<span class="badge badge-danger subscriber-status-badge" title="' . e($title) . '">Expired</span>';
                        }
                        return '<span class="badge badge-secondary">N/A</span>';
                    })
                    ->addColumn('action', function ($row) {
                        $payment = $row->subscriptionPayments->first();
                        $startDate = $payment && $payment->start_date
                            ? Carbon::parse($payment->start_date)->format('m-d-Y') : 'N/A';
                        $endDate = $payment && $payment->end_date
                            ? Carbon::parse($payment->end_date)->format('m-d-Y') : 'N/A';
                        $planName = $row->subscriptionPayments->first() && $row->subscriptionPayments->first()->plan
                            ? $row->subscriptionPayments->first()->plan->name : 'N/A';
                        $billing = 'N/A';
                        if ($row->subscriptionPayments->first() && $row->subscriptionPayments->first()->plan) {
                            $d = $row->subscriptionPayments->first()->plan->duration ?? null;
                            $billing = $d === 'year' ? 'Annually' : ($d === 'month' ? 'Monthly' : ucfirst($d ?? 'N/A'));
                        }
                        $amount = $payment ? '$' . number_format($payment->amount, 2) : 'N/A';
                        $today = Carbon::now()->format('Y-m-d');
                        $endDateVal = $payment && $payment->end_date ? Carbon::parse($payment->end_date)->format('Y-m-d') : null;
                        $statusText = ($payment && (int) $payment->status === 1 && $endDateVal && $endDateVal >= $today) ? 'Active' : 'Expired';
                        if (!$payment) {
                            $statusText = 'N/A';
                        }

                        return '<button type="button" class="btn btn-sm btn-outline-primary btn-view-subscriber" ' .
                            'data-username="' . e($row->user_name ?? 'N/A') . '" ' .
                            'data-email="' . e($row->email ?? '') . '" ' .
                            'data-plan="' . e($planName) . '" ' .
                            'data-billing="' . e($billing) . '" ' .
                            'data-amount="' . e($amount) . '" ' .
                            'data-start="' . e($startDate) . '" ' .
                            'data-end="' . e($endDate) . '" ' .
                            'data-status="' . e($statusText) . '" ' .
                            'title="View details"><i class="fa fa-eye"></i> View</button>';
                    })
                    ->editColumn('user_name', function ($row) {
                        return $row->user_name ?? 'N/A';
                    })
                    ->editColumn('email', function ($row) {
                        $email = $row->email ?? '';
                        if ($email) {
                            return '<a href="mailto:' . e($email) . '" class="subscriber-email-link" title="Send email">' . e($email) . '</a>';
                        }
                        return 'N/A';
                    })
                    ->editColumn('created_at', function ($row) {
                            return $row->created_at ? $row->created_at->format('m-d-Y') : 'N/A';
                    })
                    ->rawColumns(['active_status', 'action', 'email'])
                    ->make(true);


            } catch (\Exception $e) {
                \Log::error('Subscriber DataTable Error: ' . $e->getMessage());
                return response()->json([
                    'draw' => intval($request->input('draw')),
                    'recordsTotal' => 0,
                    'recordsFiltered' => 0,
                    'data' => [],
                    'error' => 'Failed to load subscriber data. Please try again.'
                ], 500);
            }
        }

        return view('admin.subscriber.index', compact('title', 'breadcrumbs', 'planBreakdown', 'totalActiveSubscriptions', 'totalSubscribers'));
    }

    /**
     * Random draw for giveaway
     */
    public function randomDraw(Request $request)
    {
        try {
            $activeSubscribers = User::where('is_premium', 1)
                ->whereHas('subscriptionPayments', function($q) {
                    $q->where('status', 1)
                      ->where('end_date', '>=', Carbon::now()->format('Y-m-d'));
                })
                ->inRandomOrder()
                ->first();

            if ($activeSubscribers) {
                return response()->json([
                    'status' => true,
                    'message' => 'Winner selected successfully.',
                    'data' => [
                        'username' => $activeSubscribers->user_name ?? 'N/A',
                        'email' => $activeSubscribers->email
                    ]
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'No active subscribers found.',
                    'data' => (object)[]
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => (object)[]
            ]);
        }
    }

    /**
     * Export subscriber data
     */
    public function export(Request $request)
    {
        $planStatus = $request->input('plan_status', '');
        $filename = 'subscribers_' . date('Y-m-d');
        if ($planStatus) {
            $filename .= '_' . $planStatus;
        }
        $filename .= '.xlsx';
        
        return Excel::download(new SubscriberExport($planStatus), $filename);
    }
}

