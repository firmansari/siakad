<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'matkul';

    protected $primaryKey = 'id_mk';

    protected $guarded = [];

    protected $casts = [
        'id_jenj_didik' => 'integer',
        'sks_mk' => 'integer',
        'sks_tm' => 'integer',
        'sks_prak' => 'integer',
        'sks_prak_lap' => 'integer',
        'sks_sim' => 'integer',
        'a_sap' => 'integer',
        'a_silabus' => 'integer',
        'a_bahan_ajar' => 'integer',
        'acara_prak' => 'integer',
        'a_diktat' => 'integer',
        'tgl_mulai_efektif' => 'date',
        'tgl_akhir_efektif' => 'date',
        'soft_delete' => 'integer',
        'last_update' => 'datetime'
    ];

    public function jenis()
    {
        return $this->belongsTo(JenisMataKuliah::class, 'jns_mk', 'kode')->withDefault();
    }

    public function kelompok()
    {
        return $this->belongsTo(KelompokMataKuliah::class, 'kel_mk', 'kode')->withDefault();
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'id_sms', 'id_sms')->withDefault();
    }
}
