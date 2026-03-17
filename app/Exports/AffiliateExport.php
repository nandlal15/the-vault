<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Models\Affiliate;
use App\Models\User;
use App\Models\AffiliateRevenueTracking;
use Carbon\Carbon;

class AffiliateExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        // Empty dates = all-time; when both provided = filter by range
        $this->startDate = $startDate ?: null;
        $this->endDate = $endDate ?: null;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Affiliate::with('revenueTracking')->get();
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
        $newSubsQuery = User::where('affiliate_id', $affiliate->id);
        if ($this->startDate && $this->endDate) {
            $newSubsQuery->whereBetween('created_at', [$this->startDate, $this->endDate]);
        }
        $newSubscribers = $newSubsQuery->count();

        $cancellationsQuery = AffiliateRevenueTracking::where('affiliate_id', $affiliate->id)
            ->where('event_type', 'cancellation');
        if ($this->startDate && $this->endDate) {
            $cancellationsQuery->whereBetween('event_date', [$this->startDate, $this->endDate]);
        }
        $cancellations = $cancellationsQuery->count();

        $revenueQuery = AffiliateRevenueTracking::where('affiliate_id', $affiliate->id)
            ->whereIn('event_type', ['purchase', 'renewal']);
        if ($this->startDate && $this->endDate) {
            $revenueQuery->whereBetween('event_date', [$this->startDate, $this->endDate]);
        }
        $totalRevenue = $revenueQuery->sum('gross_revenue');

        $payoutQuery = AffiliateRevenueTracking::where('affiliate_id', $affiliate->id)
            ->whereIn('event_type', ['purchase', 'renewal']);
        if ($this->startDate && $this->endDate) {
            $payoutQuery->whereBetween('event_date', [$this->startDate, $this->endDate]);
        }
        $totalPayout = $payoutQuery->sum('due_amount');

        $activeSubscribers = User::where('affiliate_id', $affiliate->id)
            ->where('is_premium', 1)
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
