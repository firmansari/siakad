<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiSemester extends Model
{
    use HasFactory;

    protected $table = 'nilai_smt_mhs';

    protected $primaryKey = null;
    public $incrementing = false;

    protected $guarded = [];

    public function kelas()
    {
        return $this->belongsTo(KelasKuliah::class, 'id_kls', 'id_kls')->withDefault();
    }
}
