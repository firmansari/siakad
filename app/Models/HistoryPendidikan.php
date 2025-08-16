<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoryPendidikan extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'reg_pd';

    protected $primaryKey = 'id_reg_pd';

    protected $guarded = [];

    protected $casts = [
        'tgl_masuk_sp' => 'date',
        'id_jns_daftar' => 'integer',
        'id_jalur_masuk' => 'integer',
        'id_pembiayaan' => 'integer'
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_pd', 'id_pd')->withDefault();
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class, 'mulai_smt', 'id_semester')->withDefault();
    }

    public function jenis()
    {
        return $this->belongsTo(JenisPendaftaran::class, 'id_jns_daftar', 'id_jns_daftar')->withDefault();
    }

    public function jalur()
    {
        return $this->belongsTo(JalurMasuk::class, 'id_jalur_masuk', 'id_jalur_masuk')->withDefault();
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'id_sms', 'id_sms')->withDefault();
    }
}
