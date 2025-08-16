<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pejabat extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipe',
        'nama',
        'kd_prodi',
        'tanggal_mulai',
        'tanggal_selesai',
        'no_sk',
        'ttd_image'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi2::class, 'kd_prodi', 'kode_prodi');
    }
}
