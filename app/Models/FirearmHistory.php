<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\GunDetail;
use App\Models\FirearmImage;
use App\Models\User;
use App\Models\FirearmAccessory;

class FirearmHistory extends Model
{
    use HasFactory;
    protected $table = 'firearm_histories';

    public $appends = ['transfer_accessories'];

    public function transfer_firearm(){
       return $this->hasOne("App\Models\GunDetail", 'id', 'firearm_id'); 
    }
      
    public function user_transper()
    {
        return $this->hasOne("App\Models\User", 'id', 'transfer_id')->select('id', 'user_name','profile_picture');
    } 
    
    public function transfer_accessory_images(){
        return $this->hasMany("App\Models\FirearmImage", 'accessory_id', 'accessory_id')->select('id', 'image');
    }


    public function getTransferAccessoriesAttribute()
    {
        if (empty($this->accessories_id)) {
            return [];
        }

        $accessories_ids = explode(',', $this->accessories_id);

        return FirearmAccessory::whereIn('id', $accessories_ids)->with('accessories_images','accessory_document','accessories_menufracturers')->get();
    }

    
   

   
}
