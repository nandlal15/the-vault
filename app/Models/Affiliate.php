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

    public function campaigns()
    {
        return $this->hasMany(AffiliateCampaign::class);
    }

    public function attributions()
    {
        return $this->hasMany(UserAffiliateAttribution::class);
    }

    public function revenueTracking()
    {
        return $this->hasMany(AffiliateRevenueTracking::class);
    }
}
