<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BobotIsi extends Model
{
    use HasFactory;

    protected $table = 'tb_bobot_isi';

    protected $primaryKey = 'id_bobot';

    protected $guarded = [];
}
