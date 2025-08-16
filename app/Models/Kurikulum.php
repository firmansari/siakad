<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kurikulum extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'kurikulum_sp';

    protected $primaryKey = 'id_kurikulum_sp';

    protected $guarded = [];

    protected $casts = [
        'id_jenj_didik' => 'integer',
        'jml_sem_normal' => 'integer',
        'jml_sks_lulus' => 'integer',
        'jml_sks_wajib' => 'integer',
        'jml_sks_pilihan' => 'integer',
        'last_update' => 'datetime',
        'last_sync' => 'datetime',
        'id_smt' => 'integer'
    ];

    public function semester()
    {
        return $this->belongsTo(Semester::class, 'id_smt', 'id_semester')->withDefault();
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'id_sms', 'id_sms')->withDefault();
    }
}
