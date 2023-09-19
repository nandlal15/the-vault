<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Follower extends Model
{
    use HasFactory;
    protected $fillable = [
        'following_id','follower_id', 'created_at','updated_at'
    ];

    public function follower(){
        return $this->hasMany('App\Models\User','id','follower_id');
    }

    public function following(){
        return $this->hasMany('App\Models\User','id','following_id');
    }
}