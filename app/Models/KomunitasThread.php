<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KomunitasThread extends Model
{
    use HasFactory;

    protected $table = 'topik_komunitas';

    protected $fillable = [
        'judul',
        'isi',
        'siswa_id',
        'anonim',
    ];

    protected $casts = [
        'anonim' => 'boolean',
    ];

    public function author()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function comments()
    {
        return $this->hasMany(KomunitasComment::class, 'thread_id');
    }
}
