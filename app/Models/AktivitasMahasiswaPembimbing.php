<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AktivitasMahasiswaPembimbing extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'bimbing_mhs';

    protected $primaryKey = 'id_bimb_mhs';

    protected $guarded = [];

    protected $casts = [
        'urutan_promotor' => 'integer'
    ];

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_sdm', 'id_sdm')->withDefault();
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriKegiatan::class, 'id_katgiat', 'id_katgiat')->withDefault();
    }
}
