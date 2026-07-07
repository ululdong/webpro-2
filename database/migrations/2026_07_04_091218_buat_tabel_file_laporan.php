<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('file_laporan')) {
            return;
        }

        Schema::create('file_laporan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_id')->constrained('laporan')->cascadeOnDelete();
            $table->string('nama_asli')->comment('Nama file asli dari pengguna');
            $table->string('path')->comment('Path penyimpanan di server');
            $table->string('tipe')->nullable()->comment('Gambar, Video, Audio, Dokumen');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('file_laporan');
    }
};
