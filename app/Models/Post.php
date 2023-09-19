<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Post extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id','post_image','post_description','created_at','updated_at'
    ];

    protected $appends = [
        'like_count',
        'comment_count',
        'like_status',
        'report_status'
    ];

    public function getLikeCountAttribute()
    {
        $total = Like::where('post_id',$this->id)-> groupBy('post_id')
        ->selectRaw('count(*) as count')->pluck('count');
        return (count($total) > 0) ? $total[0] : 0;
    }

    public function getCommentCountAttribute()
    {
        $total = Comment::where('post_id',$this->id)-> groupBy('post_id')
        ->selectRaw('count(*) as count')->pluck('count');
        return (count($total) > 0) ? $total[0] : 0;
    }

    public function getLikeStatusAttribute()
    {        
        $user = Auth::user();
        $userId = $user->id;
        $like_status = Like::where('user_id',$userId)->where('post_id',$this->id)->first();
        
        if($like_status){
            return 1;
        }else{
            return 0;
        } 
    }

    public function getReportStatusAttribute()
    {
        $user = Auth::user();
        $userId = $user->id;
        $report_status = Report::where('report_user_id',$userId)->where('post_id',$this->id)->first();
        if($report_status){
            return 1;
        }else{
            return 0;
        } 
        
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'post_id');
    }

    
  
}
