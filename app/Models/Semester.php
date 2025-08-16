<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    use HasFactory;

    protected $table = 'ref_semester';

    protected $primaryKey = 'id_semester';

    public $timestamps = false;

    protected $fillable = [
        'id_semester',
        'tahun',
        'semester',
        'kurikulum',
        'nm_smt',
        'tgl_mulai',
        'tgl_selesai',
        'tgl_mulai_krs',
        'tgl_selesai_krs',
        'tgl_mulai_nilai',
        'tgl_mulai_nilai_s2',
        'tgl_selesai_nilai',
        'tgl_selesai_nilai_s2',
        'tgl_mulai_akt_mhs',
        'tgl_selesai_akt_mhs',
    ];

    protected $casts = [
        'id_semester' => 'integer',
        'tgl_mulai' => 'date',
        'tgl_selesai' => 'date',
        'tgl_mulai_krs' => 'date',
        'tgl_selesai_krs' => 'date',
        'tgl_mulai_nilai' => 'date',
        'tgl_mulai_nilai_s2' => 'date',
        'tgl_selesai_nilai' => 'date',
        'tgl_selesai_nilai_s2' => 'date',
        'tgl_mulai_akt_mhs' => 'date',
        'tgl_selesai_akt_mhs' => 'date'
    ];

    public function scopeAktif($query)
    {
        return $query->where('aktif', '1');
    }
}
