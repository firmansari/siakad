<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PmbImportLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_formulir',
        'nim',
        'description',
        'user_id'
    ];
}
