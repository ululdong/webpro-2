<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Bk extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, MustVerifyEmailTrait;

    protected $table = 'bk';

    protected $fillable = [
        'nama', 'nip', 'email', 'telepon', 'jabatan', 'fakultas', 'password', 'email_verified_at', 'remember_token',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function laporanDitangani()
    {
        return $this->hasMany(Laporan::class, 'bk_id');
    }

    public function catatanKasus()
    {
        return $this->hasMany(CatatanKasus::class, 'bk_id');
    }

    public function pesan()
    {
        return $this->hasMany(Pesan::class, 'bk_id');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'bk_id');
    }

    public function isAdmin(): bool
    {
        $jabatan = strtoupper(trim((string) ($this->jabatan ?? '')));

        return $jabatan === 'ADMIN' || str_contains($jabatan, 'ADMIN') || str_contains($jabatan, 'KOORDINATOR');
    }

    public function isKonselor(): bool
    {
        return ! $this->isAdmin();
    }

    public function scopeKonselor($query)
    {
                return $query->where(function ($q) {
                        $q->whereNull('jabatan')
                            ->orWhereRaw("coalesce(upper(jabatan), '') not like '%ADMIN%' AND coalesce(upper(jabatan), '') not like '%KOORDINATOR%'");
                });
    }
}
