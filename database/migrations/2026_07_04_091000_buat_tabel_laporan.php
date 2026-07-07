<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->nullable()->constrained('siswa')->nullOnDelete()
                  ->comment('Pelapor - null jika anonim');
            $table->foreignId('dibuat_oleh_siswa_id')->nullable()->constrained('siswa')->nullOnDelete()
                  ->comment('Akun siswa yang membuat laporan, tetap privat untuk laporan anonim');
            $table->foreignId('bk_id')->nullable()->constrained('bk')->nullOnDelete()
                  ->comment('Konselor BK yang menangani');
            $table->string('kode_kasus')->unique()->comment('Contoh: RPT-2026-001');
            $table->string('judul');
            $table->string('kategori')->comment('Fisik, Verbal, Siber, Sosial, dll');
            $table->enum('mode', ['anonim', 'teridentifikasi'])->default('anonim');
            $table->enum('status', [
                'dikirim',
                'dalam-tinjauan',
                'investigasi',
                'tindakan-diambil',
                'selesai',
                'tertunda'
            ])->default('dikirim');
            $table->enum('prioritas', ['Tinggi', 'Sedang', 'Rendah'])->default('Sedang');
            $table->date('tanggal_kejadian')->nullable();
            $table->time('waktu_kejadian')->nullable();
            $table->string('lokasi')->nullable();
            $table->enum('jenis_korban', ['diri-sendiri', 'siswa-lain', 'beberapa-korban'])
                  ->default('diri-sendiri');
            $table->string('nama_korban')->nullable();
            $table->string('nama_pelaku')->nullable();
            $table->string('hubungan_pelaku')->nullable();
            $table->string('kelas_pelaku')->nullable();
            $table->text('deskripsi_pelaku')->nullable();
            $table->text('deskripsi_kejadian')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
