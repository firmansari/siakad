<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnggotaAktivitasMahasiswa extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'anggota_akt_mhs';

    protected $primaryKey = 'id_ang_akt_mhs';

    protected $guarded = [];
    
    public function getJnsPeranMhsTextAttribute()
    {
        switch ($this->jns_peran_mhs) {
            case 1:
                return 'Ketua';
                break;
            case 2:
                return 'Anggota';
                break;
            default:
                return 'Personal';
                break;
        }
    }
}
