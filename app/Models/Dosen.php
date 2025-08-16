<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'sdm';

    protected $primaryKey = 'id_sdm';

    protected $guarded = [];

    public $timestamps = false;

    protected $casts = [
        'tgl_lahir' => 'date'
    ];

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'id_agama', 'kode')->withDefault();
    }

    public function status()
    {
        return $this->belongsTo(StatusPegawai::class, 'id_stat_aktif', 'id_stat_aktif');
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withDefault();
    }
}
