<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FirearmAccessory extends Model
{
    use HasFactory;
    protected $table = 'firearm_accessories';
    protected $fillable = [

        'categroy_id','menufracturer_id','model_name','accessory_condition','market_value','cost'
    ];
}
