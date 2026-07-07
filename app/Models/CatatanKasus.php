<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanKasus extends Model
{
    protected $table = 'catatan_kasus';

    protected $fillable = ['laporan_id', 'bk_id', 'isi_catatan'];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }

    public function konselor()
    {
        return $this->belongsTo(Bk::class, 'bk_id');
    }
}
