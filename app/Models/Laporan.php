<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\CatatanKasus;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $fillable = [
        'siswa_id', 'dibuat_oleh_siswa_id', 'bk_id', 'kode_kasus', 'judul', 'kategori',
        'mode', 'status', 'prioritas', 'tanggal_kejadian', 'waktu_kejadian',
        'lokasi', 'jenis_korban', 'nama_korban', 'nama_pelaku',
        'hubungan_pelaku', 'kelas_pelaku', 'deskripsi_pelaku', 'deskripsi_kejadian',
    ];

    public function pelapor()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function pembuat()
    {
        return $this->belongsTo(Siswa::class, 'dibuat_oleh_siswa_id');
    }

    public function bk()
    {
        return $this->belongsTo(Bk::class, 'bk_id');
    }

    public function konselor()
    {
        return $this->bk();
    }

    public function file()
    {
        return $this->hasMany(FileLaporan::class, 'laporan_id');
    }

    public function catatan()
    {
        return $this->hasMany(CatatanKasus::class, 'laporan_id');
    }

    public function pesan()
    {
        return $this->hasMany(Pesan::class, 'laporan_id');
    }

    public function getLabelStatusAttribute()
    {
        return match($this->status) {
            'dikirim'          => 'Dikirim',
            'dalam-tinjauan'   => 'Dalam Tinjauan',
            'investigasi'      => 'Investigasi',
            'tindakan-diambil' => 'Tindakan Diambil',
            'selesai'          => 'Selesai',
            'tertunda'         => 'Tidak Valid',
            default            => '-',
        };
    }

    public function getWarnaBadgeAttribute()
    {
        return match($this->status) {
            'dikirim'          => 'primary',
            'dalam-tinjauan'   => 'warning',
            'investigasi'      => 'info',
            'tindakan-diambil' => 'secondary',
            'selesai'          => 'success',
            'tertunda'         => 'secondary',
            default            => 'secondary',
        };
    }

    public function getProgressAttribute()
    {
        return match($this->status) {
            'dikirim'          => 20,
            'dalam-tinjauan'   => 40,
            'investigasi'      => 60,
            'tindakan-diambil' => 80,
            'selesai'          => 100,
            default            => 10,
        };
    }

    protected static function booted()
    {
        static::updated(function ($laporan) {
            if ($laporan->wasChanged('status')) {
                $old = $laporan->getOriginal('status');
                $new = $laporan->status;

                // Determine bk_id: prefer current authenticated BK if present, fallback to laporan->bk_id
                $bkId = null;
                try {
                    $bkId = Auth::guard('bk')->id() ?: $laporan->bk_id;
                } catch (\Throwable $e) {
                    $bkId = $laporan->bk_id;
                }

                $authorName = null;
                try {
                    $authorName = Auth::guard('bk')->user()?->nama;
                } catch (\Throwable $e) {
                    $authorName = null;
                }

                CatatanKasus::create([
                    'laporan_id' => $laporan->id,
                    'bk_id' => $bkId,
                    'isi_catatan' => 'Status diubah dari "' . $old . '" menjadi "' . $new . '"' . ($authorName ? ' oleh ' . $authorName : ''),
                ]);
            }
        });
    }
}
