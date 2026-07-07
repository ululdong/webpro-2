<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KomunitasComment extends Model
{
    use HasFactory;

    protected $table = 'komentar_komunitas';

    protected $fillable = [
        'thread_id',
        'siswa_id',
        'isi',
        'anonim',
    ];

    protected $casts = [
        'anonim' => 'boolean',
    ];

    public function thread()
    {
        return $this->belongsTo(KomunitasThread::class, 'thread_id');
    }

    public function author()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
