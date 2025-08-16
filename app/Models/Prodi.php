<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    use HasFactory;

    protected $table = 'sms';
    
    protected $guarded = [];

    protected $casts = [
        'sks_lulus' => 'integer',
        'id_jns_sms' => 'integer',
        'id_jenj_didik' => 'integer',
        'id_wil' => 'integer',
        'last_update' => 'datetime',
        'last_sync' => 'datetime'
    ];

    public function jenjang() {
        return $this->belongsTo(JenjangPendidikan::class, 'id_jenj_didik', 'id_jenj_didik')->withDefault();
    }

    public function scopeGici($query)
    {
        return $query->where('id_sp', config('services.gicilab.id_sp'));
    }
}
