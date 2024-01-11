<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GunCategory extends Model
{
    use HasFactory;
    protected $table ='firearm_categories';
    protected $fillable = ['category_name','deleted_at'];
}
