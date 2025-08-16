<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistrasiMatkul extends Model
{
    use HasFactory;

    protected $table = 'registrasi_matkul';

    protected $fillable = [
        'registrasi_ulang_id',
        'id_mk',
        'kode_mk',
        'nama_mk',
        'semester',
        'jumlah_sks',
    ];
}
