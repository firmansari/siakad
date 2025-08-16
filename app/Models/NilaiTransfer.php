<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiTransfer extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'ekuiv_transfer';

    protected $primaryKey = 'id_ekuivalensi';

    protected $guarded = [];

    protected $casts = [
        'sks_asal' => 'integer',
        'sks_diakui' => 'integer',
        'nilai_angka_diakui' => 'integer',
    ];

    public function matkul()
    {
        return $this->belongsTo(MataKuliah::class, 'id_mk', 'id_mk')->withDefault();
    }
}
