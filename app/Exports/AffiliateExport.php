<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Models\Affiliate;
use App\Models\UserAffiliateAttribution;
use App\Models\AffiliateRevenueTracking;
use Carbon\Carbon;

class AffiliateExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->endDate = $endDate ?? Carbon::now()->endOfMonth()->format('Y-m-d');
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Affiliate::with(['attributions', 'revenueTracking'])->get();
    }

    public function headings(): array
    {
        return [
            'Affiliate Name',
            'Email',
            'Campaign Code',
            'Payout Type',
            'Payout Value',
            'Active Subscribers',
            'New Subscribers (Period)',
            'Cancellations (Period)',
            'Total Revenue (Period)',
            'Total Payout (Period)',
            'Status',
            'Created At'
        ];
    }

    public function map($affiliate): array
    {
        $newSubscribers = UserAffiliateAttribution::where('affiliate_id', $affiliate->id)
            ->whereBetween('attributed_at', [$this->startDate, $this->endDate])
            ->count();

        $cancellations = AffiliateRevenueTracking::where('affiliate_id', $affiliate->id)
            ->where('event_type', 'cancellation')
            ->whereBetween('event_date', [$this->startDate, $this->endDate])
            ->count();

        $totalRevenue = AffiliateRevenueTracking::where('affiliate_id', $affiliate->id)
            ->whereBetween('event_date', [$this->startDate, $this->endDate])
            ->sum('gross_revenue');

        $totalPayout = AffiliateRevenueTracking::where('affiliate_id', $affiliate->id)
            ->whereBetween('event_date', [$this->startDate, $this->endDate])
            ->sum('affiliate_payout');

        $activeSubscribers = UserAffiliateAttribution::where('affiliate_id', $affiliate->id)
            ->whereHas('user', function($q) {
                $q->where('is_premium', 1);
            })
            ->count();

        return [
            $affiliate->name,
            $affiliate->email ?? 'N/A',
            $affiliate->campaign_code,
            ucfirst($affiliate->payout_type),
            $affiliate->payout_value,
            $activeSubscribers,
            $newSubscribers,
            $cancellations,
            number_format($totalRevenue, 2),
            number_format($totalPayout, 2),
            $affiliate->status == 1 ? 'Active' : 'Inactive',
            $affiliate->created_at->format('Y-m-d H:i:s')
        ];
    }
}
