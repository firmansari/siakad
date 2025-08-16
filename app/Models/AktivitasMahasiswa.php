<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AktivitasMahasiswa extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'akt_mhs';

    protected $primaryKey = 'id_akt_mhs';

    protected $guarded = [];

    protected $casts = [
        'id_jns_akt_mhs' => 'integer',
        'tgl_sk_tugas' => 'date',
        'a_komunal' => 'integer'
    ];

    public function getAKomunalTextAttribute()
    {
        return $this->a_komunal == 1 ? 'Personal' : 'Kelompok';
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi2::class, 'id_sms', 'id_sms')->withDefault();
    }

    public function jenis()
    {
        return $this->belongsTo(JenisAktivitasMahasiswa::class, 'id_jns_akt_mhs', 'id_jns_akt_mhs');
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class, 'id_smt', 'id_semester')->withDefault();
    }

    public function anggota()
    {
        return $this->hasMany(AnggotaAktivitasMahasiswa::class, 'id_akt_mhs', 'id_akt_mhs')->where('soft_delete', 0);
    }

    public function pembimbing()
    {
        return $this->hasMany(AktivitasMahasiswaPembimbing::class, 'id_akt_mhs', 'id_akt_mhs')->where('soft_delete', 0);
    }

    // scope
    public function scopeApplyFilters($query, array $filters)
    {
        $filters = collect($filters);

        if ($filters->get('semester')) {
            $query->whereSemester($filters->get('semester'));
        }

        if ($filters->get('prodi')) {
            $query->whereProdi($filters->get('prodi'));
        }

        if ($filters->get('jenis')) {
            $query->whereJenis($filters->get('jenis'));
        }
    }

    public function scopeWhereSemester($query, $semester)
    {
        return $query->where('id_smt', $semester);
    }

    public function scopeWhereProdi($query, $prodi)
    {
        return $query->where('id_sms', $prodi);
    }

    public function scopeWhereJenis($query, $jenis)
    {
        return $query->where('id_jns_akt_mhs', $jenis);
    }
}
