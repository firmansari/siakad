<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiDetail extends Model
{
    use HasFactory;

    protected $table = 'tb_nilai_detail';

    protected $guarded = [];

    public $timestamps = false;

    
}
