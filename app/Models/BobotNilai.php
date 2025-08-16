<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BobotNilai extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'bobot_nilai';

    protected $primaryKey = 'kode_bobot_nilai';

    protected $guarded = [];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'id_sms', 'id_sms')->withDefault();
    }

    // scope
    public function scopeWhereProdi($query, $id_sms)
    {
        return $query->where('id_sms', $id_sms);
    }

    public function scopeApplyFilters($query, array $filters)
    {
        $filters = collect($filters);

        if ($filters->get('prodi')) {
            $query->whereProdi($filters->get('prodi'));
        }
    }
}
