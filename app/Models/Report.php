<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;
    protected $fillable = [
        'post_user_id','post_id', 'report_user_id', 'report' ,'created_at','updated_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class , 'report_user_id');

    }
}