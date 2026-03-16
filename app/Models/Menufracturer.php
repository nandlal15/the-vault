<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menufracturer extends Model
{
  protected $table = 'firearm_menufracturers';
  protected $fillable = [
    'menufracturer_name','deleted_at'
  ];
}
