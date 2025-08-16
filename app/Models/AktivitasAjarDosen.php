<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AktivitasAjarDosen extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'akt_ajar_dosen';

    protected $primaryKey = 'id_ajar';

    protected $guarded = [];

    
}
