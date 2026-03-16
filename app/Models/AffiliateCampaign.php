<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffiliateCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'affiliate_id',
        'campaign_name',
        'campaign_code',
        'deep_link',
        'status'
    ];

    public function affiliate()
    {
        return $this->belongsTo(Affiliate::class);
    }

    public function attributions()
    {
        return $this->hasMany(UserAffiliateAttribution::class, 'campaign_id');
    }
}
