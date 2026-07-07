<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('laporan', 'dibuat_oleh_siswa_id')) {
            Schema::table('laporan', function (Blueprint $table) {
                $table->foreignId('dibuat_oleh_siswa_id')
                    ->nullable()
                    ->after('siswa_id')
                    ->constrained('siswa')
                    ->nullOnDelete()
                    ->comment('Akun siswa yang membuat laporan, tetap privat untuk laporan anonim');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('laporan', 'dibuat_oleh_siswa_id')) {
            Schema::table('laporan', function (Blueprint $table) {
                $table->dropConstrainedForeignId('dibuat_oleh_siswa_id');
            });
        }
    }
};
