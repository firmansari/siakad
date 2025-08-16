<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Mahasiswa extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'tb_mhs';

    protected $primaryKey = 'id_pd';

    protected $guarded = [];

    protected $casts = [
        'nim' => 'integer',
        'thn_angkatan' => 'integer',
        'id_wilayah' => 'integer',
        'biaya_masuk_kuliah' => 'integer',
        'tgl_lahir' => 'date',
        'tgl_masuk' => 'date',
        'tgl_lulus' => 'date',
        'tgl_lahir_ayah' => 'date',
        'tgl_lahir_ibu' => 'date',
        'tgl_lahir_wali' => 'date'
    ];

    protected $appends = [
        'TglLahirAyahFormatted',
        'TglLahirIbuFormatted',
        'TglLahirWaliFormatted',
    ];

    public function getTglLahirAyahFormattedAttribute($value)
    {
        if ($this->tgl_lahir_ayah) {
            $result =  Carbon::parse($this->tgl_lahir_ayah)->format('Y-m-d');
            if ($result == '1970-01-01') {
                return '';
            } else {
                return $result;
            }
        } else {
            return '';
        }
    }

    public function getTglLahirIbuFormattedAttribute($value)
    {
        if ($this->tgl_lahir_ibu) {
            $result = Carbon::parse($this->tgl_lahir_ibu)->format('Y-m-d');
            if ($result == '1970-01-01') {
                return '';
            } else {
                return $result;
            }
        } else {
            return '';   
        }
    }

    public function getTglLahirWaliFormattedAttribute($value)
    {
        if ($this->tgl_lahir_wali) {
            $result =  Carbon::parse($this->tgl_lahir_wali)->format('Y-m-d');
            if ($result == '1970-01-01') {
                return '';
            } else {
                return $result;
            }
        } else {
            return '';
        }
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'kd_prodi', 'kode_prodi')
            ->where('id_sp', config('services.gicilab.id_sp'))
            ->where('soft_delete', 0);
    }

    public function status()
    {
        return $this->belongsTo(JenisKeluar::class, 'id_stt_aktif', 'id_jns_keluar')->withDefault();
    }

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'id_agama', 'kode')->withDefault();
    }

    public function nikah()
    {
        return $this->belongsTo(StatusNikah::class, 'id_stt_nikah', 'id_stt_nikah')->withDefault();
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'kode_lokasi', 'kode');
    }

    public function scopeWhereLokasi($query, $lokasi)
    {
        return $query->where('kode_lokasi', $lokasi);
    }

    public function scopeWhereProdi($query, $prodi)
    {
        return $query->whereHas('prodi', function ($q) use ($prodi) {
            $q->where('id_sms', $prodi);
        });
    }

    public function scopeWhereAngkatan($query, $angkatan)
    {
        return $query->where('thn_angkatan', $angkatan);
    }

    public function scopeWhereJk($query, $jk)
    {
        return $query->where('id_kelamin', $jk);
    }

    public function scopeWhereAgama($query, $agama)
    {
        return $query->where('id_agama', $agama);
    }

    public function scopeWhereStatus($query, $status)
    {
        return $query->where('id_stt_aktif', $status);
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

        if ($filters->get('angkatan')) {
            $query->whereAngkatan($filters->get('angkatan'));
        }

        if ($filters->get('jk')) {
            $query->whereJk($filters->get('jk'));
        }

        if ($filters->get('agama')) {
            $query->whereAgama($filters->get('agama'));
        }

        if ($filters->get('status')) {
            $query->whereStatus($filters->get('status'));
        }
    }
}
