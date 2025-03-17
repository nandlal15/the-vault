<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessoryDocument extends Model
{
    use HasFactory;

    protected $table = 'accessory_documents';

    protected $fillable = [
        'accessory_id',
        'accessory_path',
        'accessory_type'
    ];
}
