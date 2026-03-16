<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPayment extends Model
{
    use HasFactory;
    protected $table = 'subscription_payments';
    public $fillable = [
        'receipt','user_id','transaction_id','amount','platform','plan_id','created_at','updated_at','purchase_token'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function plan()
    {
        return $this->belongsTo('App\Models\SubscriptionPlan', 'plan_id', 'plan_id');
    }
}
