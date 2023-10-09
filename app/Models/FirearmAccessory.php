<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FirearmAccessory extends Model
{
    use HasFactory;
    protected $table = 'firearm_accessories';
    protected $fillable = [

        'categroy_id','manufracturer_id','model_name','accessory_condition','market_value','cost'
    ];

    public function accessories_menufracturers(){
        return $this->hasOne('App\Models\Menufracturer', 'id','manufacturer_id')->select('id','manufacturer_name');
    }
    // public function accessories_images(){
    //     return $this->hasOne('App\Models\FirearmImage','accessory_id','id')->select('id','image');
    // }
    public function accessories_images()
    {
        return $this->hasMany("App\Models\FirearmImage", 'accessory_id', 'id')->select('id', 'accessory_id', 'image', 'created_at', 'updated_at');
    }
}
