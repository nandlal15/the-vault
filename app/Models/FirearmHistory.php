<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GunDetail;
use App\Models\FirearmImage;

class FirearmHistory extends Model
{
    use HasFactory;
    protected $table = 'firearm_histories';

      
    public function user_transper()
    {
        return $this->hasMany("App\Models\User", 'id', 'transfer_id')->select('id', 'user_name', 'email');
    } 
   

   
}
