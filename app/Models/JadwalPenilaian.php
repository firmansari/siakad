<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPenilaian extends Model
{
    use HasFactory;

    protected $table = 'tbt_jadwalnilai';

    public $timestamps = false;

    protected $fillable = [
        'tgl_mulai',
        'tgl_selesai',
        'dchange',
        'uchange'
    ];

    protected $casts = [
        'tgl_mulai' => 'date',
        'tgl_selesai' => 'date',
        'dchange' => 'datetime',
        'uchange' => 'integer'
    ];
}
