<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IsiKrs extends Model
{
    use HasFactory;

    protected $table = 'isi_krs';

    protected $fillable = [
        'id_pd',
        'id_reg_pd',
        'id_smt',
        'status',
    ];
}
