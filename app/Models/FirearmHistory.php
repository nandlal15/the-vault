<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GunDetail;
use App\Models\FirearmImage;
use App\Models\User;

class FirearmHistory extends Model
{
    use HasFactory;
    protected $table = 'firearm_histories';

    public function transfer_firearm(){
       return $this->hasMany("App\Models\GunDetail", 'id', 'firearm_id'); 
    }
      
    public function user_transper()
    {
        return $this->hasMany("App\Models\User", 'id', 'transfer_id')->select('id', 'user_name');
    } 


    public function transfer_firearm_images(){
        return $this->hasMany("App\Models\FirearmImage", 'firearm_id', 'firearm_id')->select('id', 'image');

    }
    public function transfer_accessory_images(){
        return $this->hasMany("App\Models\FirearmImage", 'accessory_id', 'accessory_id')->select('id', 'image');
    }
    
   

   
}
