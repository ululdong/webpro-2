<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileLaporan extends Model
{
    protected $table = 'file_laporan';

    protected $fillable = ['laporan_id', 'nama_asli', 'path', 'tipe'];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }
}