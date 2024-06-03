<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessoriesDropdownOption extends Model
{
    use HasFactory;
    protected $fillable = ['accessory_parameter_id', 'accessory_opiton'];

    protected $table = "accessories_dropdown_options";

    public function parameter()
    {
        return $this->belongsTo(AccessoriesParameters::class);
    }
}
