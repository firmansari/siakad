<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegPtk extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'reg_ptk';

    protected $primaryKey = 'id_reg_ptk';

    public $timestamps = false;

    protected $guarded = [];
}
