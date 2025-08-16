<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_thn_ajaran';

    protected $table = 'tahun_ajaran';

    public $timestamps = false;

    protected $guarded = [];

    public function scopeAktif($query)
    {
        return $query->where('a_periode_aktif', 1);
    }
}
