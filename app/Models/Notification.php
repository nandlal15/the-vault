<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use User;

class Notification extends Model
{
    use HasFactory;
    protected $table = 'notifications';
    protected $fillable = [
        'user_id','receiver_id','title','notification_type','description','is_read','data','report_post_id'
    ];
    
    public function user_reported(){
        return $this->hasMany("App\Models\User", 'id', 'user_id')->select('users.user_name','users.id',);
    }

    public function post_user(){
        return $this->hasMany("App\Models\User", 'id', 'receiver_id')->select('users.user_name','users.id',);
    }
    public function report_post(){
        return $this->hasMany("App\Models\Post", 'id', 'report_post_id');
    }
    
}
