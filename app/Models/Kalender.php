<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kalender extends Model
{
    use HasFactory;

    public $table = 'tb_kal_akd';
    
    protected $guarded = [];
    
    protected $primaryKey = 'id_kal_akd';

    public $timestamps = false;
}
