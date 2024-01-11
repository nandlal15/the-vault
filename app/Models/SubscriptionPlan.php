<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory; 
    protected $table = 'subscription_plans';
    public $fillable = [
        'name','plan_id','time_limit','amount','duration','description','created_at','updated_at'
    ];
}
