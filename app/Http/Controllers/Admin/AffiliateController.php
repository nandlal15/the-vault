<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Affiliate;
use App\Models\AffiliateCampaign;
use App\Models\UserAffiliateAttribution;
use App\Models\AffiliateRevenueTracking;
use App\Models\User;
use App\Models\SubscriptionPayment;
use App\Models\SubscriptionPlan;
use App\Exports\AffiliateExport;
use App\Exports\SubscriberExport;
use Yajra\DataTables\Facades\DataTables;
use Validator;
use DB;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class AffiliateController extends Controller
{
    /**
     * Display affiliate list
     */
    public function index(Request $request)
    {
        $title = 'Affiliate Management';
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];

        // Calculate summary statistics
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');
        
        $totalAffiliates = Affiliate::count();
        
        $totalActiveSubs = UserAffiliateAttribution::whereHas('user', function($q) {
            $q->where('is_premium', 1);
        })->distinct('user_id')->count('user_id');
        
        $totalMonthlyPayouts = AffiliateRevenueTracking::whereBetween('event_date', [$startDate, $endDate])
            ->whereIn('event_type', ['initial_purchase', 'renewal'])
            ->sum('affiliate_payout');

        // Get all campaigns for filter
        $campaigns = AffiliateCampaign::select('campaign_code')->distinct()->get();

        if ($request->ajax()) {
            try {
                $query = Affiliate::query();
                
                // Filter by campaign if provided
                if ($request->has('campaign_filter') && !empty($request->campaign_filter)) {
                    $query->where('campaign_code', $request->campaign_filter);
                }

                // Try to add active subscribers count if table exists
                try {
                    $query->withCount([
                        'attributions as active_subscribers_count' => function($q) {
                            $q->whereHas('user', function($userQuery) {
                                $userQuery->where('is_premium', 1);
                            });
                        }
                    ]);
                } catch (\Exception $e) {
                    // If relationship fails, continue without count
                }

                $data = $query->with('campaigns')->latest()->get();


                return DataTables::of($data)
                ->addColumn('action', function ($row) {
                    $viewUrl = url('admin/affiliates/view/' . $row->id);
                    $editUrl = url('admin/affiliates/edit/' . $row->id);
                    // $deepLink = 'vaultguard://open?campaign=' . $row->campaign_code;

                    return '
                        <div class="action-width" style="display: flex; gap: 5px; justify-content: center;">
                            <a href="' . $viewUrl . '" title="View" data-toggle="tooltip">
                                <button class="btn btn-info btn-sm" style="padding: 5px 10px; min-width: 35px;">
                                    <i class="icon-eye" aria-hidden="true"></i>
                                </button>
                            </a>
                            <a href="' . $editUrl . '" title="Edit" data-toggle="tooltip">
                                <button class="btn btn-warning btn-sm" style="padding: 5px 10px; min-width: 35px;">
                                    <i class="icon-open" aria-hidden="true"></i>
                                </button>
                            </a>
                            <button class="btn btn-primary btn-sm btn-copy-deeplink" 
                                    type="button"
                                    data-toggle="tooltip" 
                                    title="Copy Deep Link"
                                    data-deep-link="' . e($row->campaigns->deep_link ?? '') . '">
                                <i class="fa fa-copy" aria-hidden="true"></i>
                            </button>
                        </div>';
                })
                ->addColumn('active_subscribers', function ($row) {
                    try {
                        return $row->active_subscribers_count ?? 0;
                    } catch (\Exception $e) {
                        return 0;
                    }
                })
                ->addColumn('payout_setting', function ($row) {
                    if ($row->payout_type == 'percentage') {
                        // return '<span class="payout-badge payout-percentage">Percentage</span> <span class="payout-value">' . $row->payout_value . '%</span>';

                        return '<span class="payout-value">' . $row->payout_value . '%</span>';
                    } else {
                        // return '<span class="payout-badge payout-flatfee">Flat Fee</span> <span class="payout-value">' . number_format($row->payout_value, 2) . ' $</span>';
                        return '<span class="payout-value">' . number_format($row->payout_value, 2) . ' $</span>';
                    }
                })
                ->addColumn('active_subscribers', function ($row) {
                    try {
                        return $row->active_subscribers_count ?? 0;
                    } catch (\Exception $e) {
                        return 0;
                    }
                })
                ->addColumn('new_subscribers', function ($row) use ($request) {
                    try {
                        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
                        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');
                        
                        $count = UserAffiliateAttribution::where('affiliate_id', $row->id)
                            ->whereBetween('attributed_at', [$startDate, $endDate])
                            ->count();
                        
                        return $count > 0 ? '+' . $count : '0';
                    } catch (\Exception $e) {
                        return '0';
                    }
                })
                ->addColumn('cancellations', function ($row) use ($request) {
                    try {
                        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
                        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');
                        
                        $count = AffiliateRevenueTracking::where('affiliate_id', $row->id)
                            ->where('event_type', 'cancellation')
                            ->whereBetween('event_date', [$startDate, $endDate])
                            ->count();
                        
                        return $count > 0 ? '-' . $count : '0';
                    } catch (\Exception $e) {
                        return '0';
                    }
                })
                ->addColumn('gross_revenue', function ($row) use ($request) {
                    try {
                        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
                        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');
                        
                        $revenue = AffiliateRevenueTracking::where('affiliate_id', $row->id)
                            ->whereBetween('event_date', [$startDate, $endDate])
                            ->whereIn('event_type', ['initial_purchase', 'renewal'])
                            ->sum('gross_revenue');
                        
                        return '$' . number_format($revenue, 2);
                    } catch (\Exception $e) {
                        return '$0.00';
                    }
                })
                ->addColumn('payout_due', function ($row) use ($request) {
                    try {
                        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
                        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');
                        
                        $payout = AffiliateRevenueTracking::where('affiliate_id', $row->id)
                            ->whereBetween('event_date', [$startDate, $endDate])
                            ->whereIn('event_type', ['initial_purchase', 'renewal'])
                            ->sum('affiliate_payout');
                        
                        return '$' . number_format($payout, 2);
                    } catch (\Exception $e) {
                        return '$0.00';
                    }
                })
                ->editColumn('name', function ($row) {
                    return '<strong>' . $row->name . '</strong>';
                })
                ->rawColumns(['action', 'name', 'payout_setting'])
                ->make(true);
            } catch (\Exception $e) {
                \Log::error('Affiliate DataTable Error: ' . $e->getMessage());
                return response()->json([
                    'draw' => intval($request->draw ?? 1),
                    'recordsTotal' => 0,
                    'recordsFiltered' => 0,
                    'data' => [],
                    'error' => 'Error loading data. Please check if migrations have been run.'
                ], 200);
            }
        }

        return view('admin.affiliate.index', compact('title', 'breadcrumbs', 'totalAffiliates', 'totalActiveSubs', 'totalMonthlyPayouts', 'campaigns', 'startDate', 'endDate'));
    }

    /**
     * Create affiliate
     */
    public function create()
    {
        $title = "Create Affiliate";
        $breadcrumbs = [
            ['name' => 'Affiliate Management', 'relation' => 'Parent', 'url' => url('admin/affiliates')],
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];

        return view('admin.affiliate.create', compact('title', 'breadcrumbs'));
    }

    /**
     * Store affiliate
     */
    public function store(Request $request)
    {
        try {
            $rules = [
                'name' => 'required|max:255',
                'email' => 'required|email:rfc,dns|max:255',
                'campaign_code' => 'required|unique:affiliates,campaign_code|max:100',
                'payout_type' => 'required|in:percentage,flat_fee',
                'payout_value' => 'required|numeric|min:0',
            ];

            if ($request->payout_type === 'percentage') {
                $rules['payout_value'] .= '|max:100';
            }

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $affiliate = new Affiliate();
            $affiliate->name = $request->name;
            $affiliate->email = $request->email;
            $affiliate->campaign_code = strtoupper($request->campaign_code);
            $affiliate->payout_type = $request->payout_type;
            $affiliate->payout_value = $request->payout_value;
            $affiliate->status = 1;
            $affiliate->save();

            // Automatically generate deep link campaign when affiliate is created
            $baseUrl = config('app.url');
            $deepLink = 'vaultguard://open?campaign=' . $affiliate->campaign_code;
            $webLink = rtrim($baseUrl, '/') . '/ref/af_id=' . $affiliate->id . '&campaign=' . $affiliate->campaign_code;

            $campaign = new AffiliateCampaign();
            $campaign->affiliate_id = $affiliate->id;
            $campaign->campaign_name = $affiliate->name . ' - Default Campaign';
            $campaign->campaign_code = $affiliate->campaign_code;
            $campaign->deep_link = $webLink;
            $campaign->status = 1;
            $campaign->save();

            return redirect()->route('admin.affiliates.index')->with('success_msg', 'Affiliate created successfully. Deep Link: ' . $deepLink . ' | Web Link: ' . $webLink);
        } catch (\Exception $e) {
            return redirect()->back()->with('error_msg', $e->getMessage())->withInput();
        }
    }

    /**
     * View affiliate details
     */
    public function view($id)
    {
        $title = "View Affiliate";
        $breadcrumbs = [
            ['name' => 'Affiliate Management', 'relation' => 'Parent', 'url' => url('admin/affiliates')],
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];

        $affiliate = Affiliate::with(['campaigns', 'attributions.user'])->find($id);
        
        if (!$affiliate) {
            return redirect()->route('admin.affiliates.index')->with('error_msg', 'Affiliate not found.');
        }

        return view('admin.affiliate.view', compact('title', 'breadcrumbs', 'affiliate'));
    }

    /**
     * Edit affiliate
     */
    public function edit($id)
    {
        $title = "Edit Affiliate";
        $breadcrumbs = [
            ['name' => 'Affiliate Management', 'relation' => 'Parent', 'url' => url('admin/affiliates')],
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];

        $affiliate = Affiliate::find($id);
        
        if (!$affiliate) {
            return redirect()->route('admin.affiliates.index')->with('error_msg', 'Affiliate not found.');
        }

        return view('admin.affiliate.edit', compact('title', 'breadcrumbs', 'affiliate'));
    }

    /**
     * Update affiliate
     */
    public function update(Request $request, $id)
    {
        try {
            $rules = [
                'name' => 'required|max:255',
                'email' => 'required|email:rfc,dns|max:255',
                'campaign_code' => 'required|unique:affiliates,campaign_code,' . $id . '|max:100',
                'payout_type' => 'required|in:percentage,flat_fee',
                'payout_value' => 'required|numeric|min:0',
            ];

            if ($request->payout_type === 'percentage') {
                $rules['payout_value'] .= '|max:100';
            }

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $affiliate = Affiliate::find($id);
            if (!$affiliate) {
                return redirect()->route('admin.affiliates.index')->with('error_msg', 'Affiliate not found.');
            }

            $affiliate->name = $request->name;
            $affiliate->email = $request->email;            
            $affiliate->payout_type = $request->payout_type;
            $affiliate->payout_value = $request->payout_value;
            $affiliate->save();

            return redirect()->route('admin.affiliates.index')->with('success_msg', 'Affiliate updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_msg', $e->getMessage())->withInput();
        }
    }

    /**
     * Affiliate analytics dashboard
     */
    public function analytics($id, Request $request)
    {
        $title = "Affiliate Analytics";
        $breadcrumbs = [
            ['name' => 'Affiliate Management', 'relation' => 'Parent', 'url' => url('admin/affiliates')],
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];

        $affiliate = Affiliate::find($id);
        if (!$affiliate) {
            return redirect()->route('admin.affiliates.index')->with('error_msg', 'Affiliate not found.');
        }

        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');

        // Monthly breakdown
        $monthlyData = AffiliateRevenueTracking::where('affiliate_id', $id)
            ->select(
                DB::raw('DATE_FORMAT(event_date, "%Y-%m") as month'),
                DB::raw('SUM(CASE WHEN event_type = "initial_purchase" THEN 1 ELSE 0 END) as new_subs'),
                DB::raw('SUM(CASE WHEN event_type = "cancellation" THEN 1 ELSE 0 END) as cancellations'),
                DB::raw('SUM(gross_revenue) as total_revenue')
            )
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->get();

        // New subscribers in period
        $newSubscribers = UserAffiliateAttribution::where('affiliate_id', $id)
            ->whereBetween('attributed_at', [$startDate, $endDate])
            ->with(['user' => function($q) {
                $q->with('plans');
            }])
            ->get()
            ->map(function($attribution) use ($affiliate) {
                $user = $attribution->user;
                $payout = $this->calculatePayout($affiliate, $user);
                return [
                    'user' => $user,
                    'payout' => $payout,
                    'attributed_at' => $attribution->attributed_at
                ];
            });

        // Cancelled subscribers in period
        $cancelledSubscribers = AffiliateRevenueTracking::where('affiliate_id', $id)
            ->where('event_type', 'cancellation')
            ->whereBetween('event_date', [$startDate, $endDate])
            ->with(['user' => function($q) {
                $q->with('plans');
            }])
            ->get();

        // Total active subscribers
        $activeSubscribers = UserAffiliateAttribution::where('affiliate_id', $id)
            ->whereHas('user', function($q) {
                $q->where('is_premium', 1);
            })
            ->with(['user' => function($q) {
                $q->with('plans');
            }])
            ->get();

        // Calculate total revenue and payout
        $totalRevenue = AffiliateRevenueTracking::where('affiliate_id', $id)
            ->whereBetween('event_date', [$startDate, $endDate])
            ->sum('gross_revenue');

        $totalPayout = AffiliateRevenueTracking::where('affiliate_id', $id)
            ->whereBetween('event_date', [$startDate, $endDate])
            ->sum('affiliate_payout');

        return view('admin.affiliate.analytics', compact(
            'title', 
            'breadcrumbs', 
            'affiliate', 
            'monthlyData', 
            'newSubscribers', 
            'cancelledSubscribers', 
            'activeSubscribers',
            'startDate',
            'endDate',
            'totalRevenue',
            'totalPayout'
        ));
    }

    /**
     * Subscriber analytics and giveaway
     */
    public function subscriberAnalytics(Request $request)
    {
        $title = "Subscriber Analytics & Giveaway";
        $breadcrumbs = [
            ['name' => $title, 'relation' => 'Current', 'url' => '']
        ];

        // Plan breakdown
        $planBreakdown = SubscriptionPayment::select(
                'subscription_payments.plan_id',
                'subscription_plans.name',
                DB::raw('COUNT(DISTINCT subscription_payments.user_id) as active_count')
            )
            ->join('subscription_plans', 'subscription_plans.plan_id', '=', 'subscription_payments.plan_id')
            ->where('subscription_payments.status', 1)
            ->where('subscription_payments.end_date', '>=', Carbon::now()->format('Y-m-d'))
            ->groupBy('subscription_payments.plan_id', 'subscription_plans.name')
            ->get();

        $totalActiveSubscriptions = SubscriptionPayment::where('status', 1)
            ->where('end_date', '>=', Carbon::now()->format('Y-m-d'))
            ->distinct('user_id')
            ->count('user_id');

        if ($request->ajax()) {
            $query = User::where('is_premium', 1)
                ->with(['plans', 'subscriptionPayments' => function($q) {
                    $q->where('status', 1)
                      ->where('end_date', '>=', Carbon::now()->format('Y-m-d'))
                      ->latest()
                      ->first();
                }]);

            $data = $query->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('plan_name', function ($row) {
                    return $row->plans->name ?? 'N/A';
                })
                ->addColumn('billing_frequency', function ($row) {
                    $payment = $row->subscriptionPayments->first();
                    if ($payment && $payment->plan) {
                        return $payment->plan->duration ?? 'N/A';
                    }
                    return 'N/A';
                })
                ->addColumn('active_status', function ($row) {
                    return $row->is_premium == 1 ? 'Active' : 'Inactive';
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('m/d/Y');
                })
                ->rawColumns([])
                ->make(true);
        }

        return view('admin.affiliate.subscriber-analytics', compact('title', 'breadcrumbs', 'planBreakdown', 'totalActiveSubscriptions'));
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
     * Export affiliate data
     */
    public function exportAffiliates(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->format('Y-m-d');

        return Excel::download(new AffiliateExport($startDate, $endDate), 'affiliates_' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Export subscriber data
     */
    public function exportSubscribers(Request $request)
    {
        return Excel::download(new SubscriberExport(), 'subscribers_' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Update affiliate status
     */
    public function status(Request $request)
    {
        $id = $request->id;
        $row = Affiliate::whereId($id)->first();
       
        $row->status = $row->status == 1 ? 0 : 1;
        $row->save();

        return response()->json(['success' => 'Affiliate status changed successfully.', 'val' => $row->status]);
    }

    /**
     * Calculate payout for a user
     */
    private function calculatePayout($affiliate, $user)
    {
        $latestPayment = SubscriptionPayment::where('user_id', $user->id)
            ->where('status', 1)
            ->latest()
            ->first();

        if (!$latestPayment) {
            return 0;
        }

        if ($affiliate->payout_type == 'percentage') {
            return ($latestPayment->amount * $affiliate->payout_value) / 100;
        } else {
            return $affiliate->payout_value;
        }
    }
}
