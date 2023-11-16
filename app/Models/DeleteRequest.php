<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeleteRequest extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id','email','reason','created_at','updated_at'
    ];
    protected $table = 'delete_requests';
}
