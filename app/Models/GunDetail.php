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
        return $this->hasMany("App\Models\FirearmImage", 'firearm_id', 'id')->select('id', 'firearm_id', 'image', 'created_at', 'updated_at');
    }
    
    public function firearm_accessories(){
        return $this->hasMany('App\Models\FirearmAccessory','firearm_id', 'id')->where('deleted_at',0);
    }

    public function deleted_firearm_accessories(){
        return $this->hasMany('App\Models\FirearmAccessory','firearm_id', 'id')->where('deleted_at',1);
    }
        
    public function firearm_categories(){
        return $this->hasOne('App\Models\GunCategory','id', 'firearm_category_id')->select('id','category_name');
    }
    public function firearm_manufacturers(){
        return $this->hasOne('App\Models\Menufracturer','id', 'manufacturer_id')->select('id','manufacturer_name');
    }
    public function user(){
        return $this->belongsTo(User::class);
    }

    public function firearm_document(){
        return $this->hasMany("App\Models\FirearmDocument",'firearm_id','id');
    }

   




    
}
