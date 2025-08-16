<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles, HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $table = 'gici_users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'is_active',
        'user_type',
        'avatar',
        'lokasi',
        'banned_until',
        'dob'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'dob' => 'date'
    ];

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return Storage::url($this->avatar);
        } else {
            return asset('media/avatars/avatar1.jpg');
        }
    }

    public function getIsActiveTextAttribute()
    {
        return $this->is_active ? '<span class="badge bg-success">AKTIF</span>' : '<span class="badge bg-secondary">NON AKTIF</span>';
    }

    public function lokasi_cabang()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi', 'kode')->withDefault();
    }

    public function prodis()
    {
        return $this->belongsToMany(Prodi2::class, 'user_has_prodis', 'user_id', 'prodi_id');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id', 'user_id')->withDefault();
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id', 'user_id')->withDefault();
    }
}
