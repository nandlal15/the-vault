<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetachTransferAccessory extends Model
{
    use HasFactory;
    protected $fillable =[
        'user_id','firearm_id','accessories_id'
    ];
    protected $table = "detach_transfer_accessories";
}
