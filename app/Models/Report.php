<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;
    protected $fillable = [
        'post_type','post_user_id','post_id', 'user_id', 'description'
    ];

    public function report_post_user(){
        return $this->hasMany("App\Models\User", 'id', 'user_id')->where('status',1)->where('deleted_at',0);
    }

    public function post_user(){
        return $this->hasMany("App\Models\User", 'id', 'post_user_id')->where('status',1)->where('deleted_at',0);
    }
    public function report_post(){
        return $this->hasMany("App\Models\Post", 'id', 'post_id')->where('deleted_at',0);
    }
    
   
    
}