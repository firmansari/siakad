<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kaprodi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'prodi_id',
        'semester_mulai',
        'semester_selesai',
    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi2::class, 'prodi_id', 'kode_prodi');
    }

    public function sem_mulai()
    {
        return $this->belongsTo(Semester::class, 'semester_mulai', 'id_semester');
    }

    public function sem_selesai()
    {
        return $this->belongsTo(Semester::class, 'semester_selesai', 'id_semester');
    }
}
