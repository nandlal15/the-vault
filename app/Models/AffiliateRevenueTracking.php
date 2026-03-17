<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffiliateRevenueTracking extends Model
{
    use HasFactory;

    /**
     * Table name override
     * Note: Migration created `affiliate_revenue_tracking` (singular),
     * so we need to override Laravel's default pluralised name.
     * Added: 2026-03-10
     */
    protected $table = 'affiliate_revenue_tracking';

    protected $fillable = [
        'affiliate_id',
        'user_id',
        'transaction_id',
        'subscription_product_id',
        'gross_revenue',
        'paid_amount',
        'due_amount',
        'event_type',
        'event_date'
    ];

    protected $casts = [
        'gross_revenue' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_amount' => 'decimal:2',
        'event_date' => 'datetime'
    ];

    public function affiliate()
    {
        return $this->belongsTo(Affiliate::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
