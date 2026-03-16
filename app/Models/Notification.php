<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Notification extends Model
{
    use HasFactory;
    protected $table = 'notifications';
    protected $fillable = [
        'user_id','receiver_id','title','notification_type','transfer_request','description','is_read','data','report_post_id'
    ];

    protected $appends = ['sender_name','receiver_name'];


    public function getSenderNameAttribute(){
        if($this->user_id != null && $this->user_id != ""){
            return User::whereId($this->user_id)->pluck('user_name')->first();
        }
    }

    public function getReceiverNameAttribute(){
      
        $receiver_name = User::whereId($this->receiver_id)->pluck('user_name')->first();
        if($receiver_name == null){
            $receiver_name = "The-Vault";
        }         

         return $receiver_name;
    }

    
    public function user_reported(){
        return $this->hasOne("App\Models\User", 'id', 'user_id')->select('users.user_name','users.id',);
    }

    public function post_user(){
        return $this->hasOne("App\Models\User", 'id', 'receiver_id')->select('users.user_name','users.id',);
    }
    public function report_post(){
        return $this->hasOne("App\Models\Post", 'id', 'report_post_id');
    }
    
}
