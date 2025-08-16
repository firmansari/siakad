<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InputNilai extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_kls',
        'user_id',
        'submit_date',
        'approve_date',
        'approve_by',
        'status'
    ];

    protected $casts = [
        'submit_date' => 'datetime',
        'approve_date' => 'datetime',
    ];
}
