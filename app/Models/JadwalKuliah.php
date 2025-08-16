<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalKuliah extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'tbl_jadwalkuliah';
    
    protected $primaryKey = 'id_jadwal';

    protected $guarded = [];

    public $timestamps = false;

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'id_sms', 'id_sms')->withDefault();
    }

    public function kelas()
    {
        return $this->belongsTo(KelasKuliah::class, 'id_kls', 'id_kls')->withDefault();
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'id_ruang', 'id_ruang')->withDefault();
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class, 'id_smt', 'id_semester')->withDefault();
    }

    public function scopeWhereSemester($query, $semester)
    {
        return $query->where('id_smt', $semester);
    }

    public function scopeWhereProdi($query, $prodi)
    {
        return $query->where('id_sms', $prodi);
    }

    public function scopeApplyFilters($query, $filters = [])
    {
        $filters = collect($filters);

        if ($filters->get('semester')) {
            $query->whereSemester($filters->get('semester'));
        }
        if ($filters->get('prodi')) {
            $query->whereProdi($filters->get('prodi'));
        }
    }
}
