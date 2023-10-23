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

    public function user()
    {
        return $this->belongsTo(User::class , 'report_user_id');

    }

    public function posts()
    {
        return $this->hasMany(Post::class, 'id');
    }
   
    
}