<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessoriesParameters extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type'];
    protected $table = "accessories_parameters";
    

    public function dropdownOptions()
    {
        return $this->hasMany(AccessoriesDropdownOption::class , 'accessory_parameter_id');
    }
}
