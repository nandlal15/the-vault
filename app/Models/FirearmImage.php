<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FirearmImage extends Model
{
    protected $table = 'firearm_images';
    protected $fillable = ['user_id','firearm_id','image'];

}
