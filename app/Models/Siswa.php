<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Siswa extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, MustVerifyEmailTrait;

    protected $table = 'siswa';

    protected $fillable = [
        'nama', 'nim', 'email', 'telepon', 'fakultas', 'password', 'email_verified_at', 'remember_token',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'dibuat_oleh_siswa_id');
    }

    public function laporanTeridentifikasi()
    {
        return $this->hasMany(Laporan::class, 'siswa_id');
    }

    public function pesan()
    {
        return $this->hasMany(Pesan::class, 'siswa_id');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'siswa_id');
    }

    public function threads()
    {
        return $this->hasMany(KomunitasThread::class, 'siswa_id');
    }

    public function komentar()
    {
        return $this->hasMany(KomunitasComment::class, 'siswa_id');
    }

    public function getNameAttribute()
    {
        return $this->attributes['nama'] ?? null;
    }

    public function setNameAttribute($value)
    {
        $this->attributes['nama'] = $value;
    }
}
