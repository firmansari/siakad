<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelasKuliah extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'kelas_kuliah';

    protected $primaryKey = 'id_kls';

    protected $guarded = [];

    protected $casts = [
        'sks_mk' => 'integer',
        'sks_tm' => 'integer',
        'sks_prak' => 'integer',
        'sks_prak_lap' => 'integer',
        'sks_sim' => 'integer',
        'a_selenggara_pditt' => 'integer',
        'a_pengguna_pditt' => 'integer',
        'tgl_mulai_koas' => 'date',
        'tgl_selesai_koas' => 'date',
        'lingkup' => 'integer',
    ];

    public function matkul()
    {
        return $this->belongsTo(MataKuliah::class, 'id_mk', 'id_mk')->withDefault();
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class, 'id_smt', 'id_semester')->withDefault();
    }

    public function kurikulum()
    {
        return $this->belongsTo(Kurikulum::class, 'id_kurikulum_sp', 'id_kurikulum_sp')->withDefault();
    }

    public function getLingkupTextAttribute()
    {
        switch ($this->lingkup) {
            case 1:
                return 'Internal';
                break;            
            case 2:
                return 'External';
                break;            
            case 3:
                return 'Campuran';
                break;            
            default:
                return $this->lingkup;
                break;
        }
    }

    public function getModeTextAttribute()
    {
        switch ($this->mode) {
            case 'O':
                return 'Online';
                break;
            case 'F':
                return 'Offline';
                break;
            case 'M':
                return 'Campuran';
                break;
            
            default:
                # code...
                break;
        }
    }

    // scope
    public function scopeWhereLokasi($query, $lokasi)
    {
        return $query->where('kode_lokasi', $lokasi);
    }

    public function scopeWhereProdi($query, $prodi)
    {
        return $query->where('id_sms', $prodi);
    }

    public function scopeWhereSemester($query, $semester)
    {
        return $query->where('id_smt', $semester);
    }

    public function scopeApplyFilters($query, array $filters)
    {
        $filters = collect($filters);

        if ($filters->get('lokasi')) {
            $query->whereLokasi($filters->get('lokasi'));
        }

        if ($filters->get('prodi')) {
            $query->whereProdi($filters->get('prodi'));
        }

        if ($filters->get('semester')) {
            $query->whereSemester($filters->get('semester'));
        }
    }
}
