<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeederImportLog extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'response_data' => 'json'
    ];
}
