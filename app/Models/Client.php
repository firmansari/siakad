<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Client extends Model
{
    use HasFactory, HasApiTokens;

    protected $fillable = [
        'name',
        'uuid',
        'description',
        'is_active',
        'access_key',
    ];

    public function getIsActiveTextAttribute()
    {
        return $this->is_active ? '<span class="badge badge-success">AKTIF</span>' : '<span class="badge badge-secondary">NON AKTIF</span>';
    }
}
