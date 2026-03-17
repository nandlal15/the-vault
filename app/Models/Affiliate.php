<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Affiliate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'campaign_code',
        'payout_type',
        'payout_value',
        'status'
    ];

    protected $appends = [
        'deep_link'
    ];

    public function getDeepLinkAttribute()
    {
        return rtrim(config('app.url'), '/') . '/ref/influencer_id=' . encrypt($this->id) . '&campaign=' . $this->campaign_code;
    }

    /**
     * Users attributed to this affiliate (users.affiliate_id per migration)
     */
    public function users()
    {
        return $this->hasMany(User::class, 'affiliate_id', 'id');
    }

    public function revenueTracking()
    {
        return $this->hasMany(AffiliateRevenueTracking::class);
    }
}
