<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    use HasFactory;

    protected $table = 'data_wilayah';

    public function Provinsi()
    {
        return $this->belongsTo(Wilayah::class, 'id_wil', 'id_induk_wilayah')->where('id_level_wil', 1);
    }

    public function kab()
    {
        return $this->belongsTo(Wilayah::class, 'id_induk_wilayah', 'id_wil')->where('id_level_wil', 2);
    }

    public function kecamatans()
    {
        return $this->hasMany(Wilayah::class, 'id_induk_wilayah', 'id_wil')->where('id_level_wil', 3);
    }

    public function scopeWhereLevel($query, $id_level_wil)
    {
        return $query->where('id_level_wil', $id_level_wil)->orderBy('id_wil');
    }
}
