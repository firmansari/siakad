<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisAktivitasMahasiswa extends Model
{
    use HasFactory;

    const CREATED_AT = 'create_date';
    const UPDATED_AT = 'last_update';

    protected $table = 'jenis_akt_mhs';

    protected $primaryKey = 'id_jns_akt_mhs';

    protected $guarded = [];

    protected $casts = [
        'id_jns_akt_mhs' => 'integer'
    ];

    protected function serializeDate(\DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}
