<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    protected $table = 'pesan';

    protected $fillable = [
        'siswa_id', 'bk_id', 'pengirim', 'laporan_id', 'isi', 'dibaca_pada',
    ];

    protected $casts = ['dibaca_pada' => 'datetime'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function bk()
    {
        return $this->belongsTo(Bk::class, 'bk_id');
    }

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }

    public function sudahDibaca()
    {
        return $this->dibaca_pada !== null;
    }
}
