<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistrasiUlang extends Model
{
    use HasFactory;

    protected $table = 'registrasi_ulang';

    protected $fillable = [
        'nim',
        'semester_code',
        'semester',
        'prodi_code',
        'waktu_kuliah',
    ];
}
