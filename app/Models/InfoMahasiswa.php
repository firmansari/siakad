<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfoMahasiswa extends Model
{
    use HasFactory;

    protected $table = 'info_mahasiswa';

    protected $fillable = [
        'nim',
        'name',
        'gender',
        'place_dob',
        'dob',
        'phone',
        'phone2',
        'email',
        'address',
        'office_name',
        'office_address',
    ];
}
