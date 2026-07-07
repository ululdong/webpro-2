<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $fillable = ['siswa_id', 'bk_id', 'tipe', 'judul', 'isi', 'thread_id', 'jumlah', 'dibaca_pada'];

    protected $casts = [
        'dibaca_pada' => 'datetime',
        'jumlah' => 'integer',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function bk()
    {
        return $this->belongsTo(Bk::class, 'bk_id');
    }

    public function thread()
    {
        return $this->belongsTo(\App\Models\KomunitasThread::class, 'thread_id');
    }

    public function sudahDibaca()
    {
        return $this->dibaca_pada !== null;
    }
}
