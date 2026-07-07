<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nim')->nullable()->comment('Nomor Induk Mahasiswa/Siswa');
            $table->string('email')->unique();
            $table->string('telepon')->nullable();
            $table->string('fakultas')->nullable();
            $table->string('password');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('bk', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nip')->nullable()->comment('Nomor induk pegawai/staf BK');
            $table->string('email')->unique();
            $table->string('telepon')->nullable();
            $table->string('jabatan')->nullable()->default('Konselor BK');
            $table->string('fakultas')->nullable()->comment('Bidang/fakultas yang ditangani konselor');
            $table->string('password');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bk');
        Schema::dropIfExists('siswa');
    }
};
