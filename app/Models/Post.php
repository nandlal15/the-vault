<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Post extends Model
{
    use HasFactory;
    protected $table = 'posts';
    protected $fillable = [
        'user_id','post_type','post_title','post_description','status','deleted_at'
    ];  

    

    // public function getReportStatusAttribute()
    // {
    //     $user = Auth::user();
    //     $userId = $user->id;
    //     $report_status = Report::where('report_user_id',$userId)->where('post_id',$this->id)->first();
    //     if($report_status){
    //         return 1;
    //     }else{
    //         return 0;
    //     } 
        
    // }

    public function user()
    {
        return $this->hasOne("App\Models\User" ,'id', 'user_id')->select('users.user_name','users.id','users.profile_picture');
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'post_id');
    }
   
     public function post_images()
    {
        return $this->hasMany(PostImage::class, 'post_id','id')->select('post_images.id','post_images.images','post_images.post_id')->where('deleted_at',0);
    }

    
  
}
