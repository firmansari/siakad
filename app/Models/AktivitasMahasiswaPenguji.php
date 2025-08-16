<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AktivitasMahasiswaPenguji extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'uji_mhs';

    protected $primaryKey = 'id_uji_mhs';

    protected $guarded = [];

    protected $casts = [
        'urutan_uji' => 'integer'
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
