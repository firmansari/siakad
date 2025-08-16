<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliahBersyarat extends Model
{
    use HasFactory;

    protected $table = 'tb_matkul_bersyarat';

    protected $guarded = [];

    public $timestamps = false;

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'id_sms', 'id_sms')->withDefault();
    }

    public function matkul()
    {
        return $this->belongsTo(MataKuliah::class, 'id_mk', 'id_mk')->withDefault();
    }

    public function matkul_syarat()
    {
        return $this->belongsTo(MataKuliah::class, 'id_mk_syarat', 'id_mk')->withDefault();
    }
}
