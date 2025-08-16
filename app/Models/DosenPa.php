<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DosenPa extends Model
{
    use HasFactory;

    protected $table = 'tbl_dosenpa';

    protected $guarded = [];

    public $timestamps = false;

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_sdm', 'id_sdm')->withDefault();
    }
}
