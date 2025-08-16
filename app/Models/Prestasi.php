<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'prestasi';

    protected $primaryKey = 'id_prestasi';

    protected $guarded = [];

    protected $casts = [
        'thn_prestasi' => 'integer'
    ];

    public function jenis()
    {
        return $this->belongsTo(JenisPrestasi::class, 'id_jns_prestasi', 'id_jns_prestasi')->withDefault();
    }

    public function tingkat()
    {
        return $this->belongsTo(TingkatPrestasi::class, 'id_tkt_prestasi', 'id_tkt_prestasi')->withDefault();
    }
    
}
