<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisPendaftaran extends Model
{
    use HasFactory;

    const CREATED_AT = 'create_date';
    const UPDATED_AT = 'last_update';

    protected $table = 'jenis_pendaftaran';

    protected $primaryKey = 'id_jns_daftar';

    protected $guarded = [];
}
