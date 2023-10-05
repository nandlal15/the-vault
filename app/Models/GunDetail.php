<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GunDetail extends Model
{
    use HasFactory;
     protected $table = 'firearms_detail';
    
    public function firearm_images()
    {
        return $this->hasMany("App\Models\FirearmImage", 'firearm_id', 'id')->select('id','accessory_id', 'firearm_id', 'image', 'created_at', 'updated_at');
    }
    public function firearm_accessories(){
        return $this->hasMany('App\Models\FirearmAccessory','firearm_id', 'id')->where('deleted_at',0);
    }
    
}
