<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Models\User;
use App\Models\SubscriptionPayment;
use Carbon\Carbon;

class SubscriberExport implements FromCollection, WithHeadings, WithMapping
{
    protected $planStatus;

    public function __construct($planStatus = '')
    {
        $this->planStatus = $planStatus;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $today = Carbon::now()->format('Y-m-d');

        $query = User::where('is_premium', 1)
            ->whereHas('subscriptionPayments', function($q) use ($today) {
                if ($this->planStatus == 'active') {
                    // Active: status = 1 AND end_date >= today
                    $q->where('status', 1)
                      ->where('end_date', '>=', $today);
                } elseif ($this->planStatus == 'expired') {
                    // Expired: status = 0 OR end_date < today
                    $q->where(function($subQ) use ($today) {
                        $subQ->where('status', 0)
                             ->orWhere('end_date', '<', $today);
                    });
                }
                // All: no additional filter, show all users with subscriptions
            })
            ->with(['plans', 'subscriptionPayments' => function($q) use ($today) {
                if ($this->planStatus == 'active') {
                    $q->where('status', 1)
                      ->where('end_date', '>=', $today)
                      ->latest()
                      ->first();
                } elseif ($this->planStatus == 'expired') {
                    $q->where(function($subQ) use ($today) {
                        $subQ->where('status', 0)
                             ->orWhere('end_date', '<', $today);
                    })
                    ->latest()
                    ->first();
                } else {
                    // All: get latest payment regardless of status
                    $q->latest()->first();
                }
            }]);

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Username',
            'Email',
            'Subscription Plan',
            'Billing Frequency',
            'Amount',
            'Start Date',
            'End Date',
            'Active Status',
            'Created At'
        ];
    }

    public function map($user): array
    {
        $payment = $user->subscriptionPayments->first();
        $plan = $payment && $payment->plan ? $payment->plan : ($user->plans ?? null);
        $today = Carbon::now()->format('Y-m-d');

        // Determine status based on payment
        $status = 'N/A';
        if ($payment) {
            if ($payment->status == 1 && $payment->end_date && $payment->end_date >= $today) {
                $status = 'Active';
            } else {
                $status = 'Expired';
            }
        }

        return [
            $user->user_name ?? 'N/A',
            $user->email ?? 'N/A',
            $plan ? ($plan->name ?? 'N/A') : 'N/A',
            $plan ? ($plan->duration ?? 'N/A') : 'N/A',
            $payment ? number_format($payment->amount, 2) : 'N/A',
            $payment && $payment->start_date ? Carbon::parse($payment->start_date)->format('Y-m-d') : 'N/A',
            $payment && $payment->end_date ? Carbon::parse($payment->end_date)->format('Y-m-d') : 'N/A',
            $status,
            $user->created_at ? $user->created_at->format('Y-m-d H:i:s') : 'N/A'
        ];
    }
}
