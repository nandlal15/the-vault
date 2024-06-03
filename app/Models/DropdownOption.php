<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DropdownOption extends Model
{
    use HasFactory;

    protected $fillable = ['parameter_id', 'option'];

    public function parameter()
    {
        return $this->belongsTo(Parameter::class);
    }
}
