<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FirearmAccessory extends Model
{
    use HasFactory;
    protected $table = 'firearm_accessories';
    protected $fillable = [

        'manufacturer_id','model_name','accessory_condition','market_value','cost'
    ];

    public function accessories_menufracturers(){
        return $this->hasOne('App\Models\Menufracturer', 'id','manufacturer_id')->select('id','manufacturer_name');
    }
 
    public function accessories_images()
    {
        return $this->hasMany("App\Models\FirearmImage", 'accessory_id', 'id')->select('id', 'image','accessory_id');
    }

    public function user(){
        return $this->hasOne('App\Models\User', 'id','user_id')->select('id','user_name');
    }
    public function firearm(){
        return $this->hasOne('App\Models\GunDetail', 'id','firearm_id')->select('id','firearm_name');
    }

    public function accessory_document(){
        return $this->hasMany("App\Models\AccessoryDocument",'accessory_id','id');
    }


   


}

