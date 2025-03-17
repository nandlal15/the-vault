<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FirearmDocument extends Model
{
    use HasFactory;
    protected $table = 'firearm_documents';

    protected $fillable = [
        'firearm_id',     
        'document_path',
        'document_type'
       
    ];

}
