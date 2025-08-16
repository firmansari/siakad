<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KurikulumMatkul extends Model
{
    use HasFactory;

    protected $table = 'matkul_kurikulum';

    protected $guarded = [];

    public function matkul()
    {
        return $this->belongsTo(MataKuliah::class, 'id_mk', 'id_mk');
    }
}
