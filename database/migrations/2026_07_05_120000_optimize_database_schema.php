<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('siswa')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->index('email');
            });
        }

        if (Schema::hasTable('bk')) {
            Schema::table('bk', function (Blueprint $table) {
                $table->index('email');
            });
        }

        if (Schema::hasTable('laporan')) {
            Schema::table('laporan', function (Blueprint $table) {
                $table->index('status');
                $table->index('prioritas');
                $table->index(['siswa_id', 'created_at']);
                $table->index(['dibuat_oleh_siswa_id', 'created_at']);
                $table->index(['bk_id', 'status']);
            });
        }

        if (Schema::hasTable('file_laporan')) {
            Schema::table('file_laporan', function (Blueprint $table) {
                $table->index('laporan_id');
            });
        }

        if (Schema::hasTable('catatan_kasus')) {
            Schema::table('catatan_kasus', function (Blueprint $table) {
                $table->index('laporan_id');
                $table->index('bk_id');
            });
        }

        if (Schema::hasTable('notifikasi')) {
            Schema::table('notifikasi', function (Blueprint $table) {
                $table->index('siswa_id');
                $table->index('bk_id');
                $table->index('dibaca_pada');
            });
        }

        if (Schema::hasTable('pesan')) {
            Schema::table('pesan', function (Blueprint $table) {
                $table->index('laporan_id');
                $table->index('siswa_id');
                $table->index('bk_id');
                $table->index('dibaca_pada');
            });
        }

        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('personal_access_tokens');
        Schema::dropIfExists('users');
    }

    public function down(): void
    {
        if (Schema::hasTable('siswa')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->dropIndex(['email']);
            });
        }

        if (Schema::hasTable('bk')) {
            Schema::table('bk', function (Blueprint $table) {
                $table->dropIndex(['email']);
            });
        }

        if (Schema::hasTable('laporan')) {
            Schema::table('laporan', function (Blueprint $table) {
                $table->dropIndex(['status']);
                $table->dropIndex(['prioritas']);
                $table->dropIndex(['siswa_id', 'created_at']);
                $table->dropIndex(['dibuat_oleh_siswa_id', 'created_at']);
                $table->dropIndex(['bk_id', 'status']);
            });
        }

        if (Schema::hasTable('file_laporan')) {
            Schema::table('file_laporan', function (Blueprint $table) {
                $table->dropIndex(['laporan_id']);
            });
        }

        if (Schema::hasTable('catatan_kasus')) {
            Schema::table('catatan_kasus', function (Blueprint $table) {
                $table->dropIndex(['laporan_id']);
                $table->dropIndex(['bk_id']);
            });
        }

        if (Schema::hasTable('notifikasi')) {
            Schema::table('notifikasi', function (Blueprint $table) {
                $table->dropIndex(['siswa_id']);
                $table->dropIndex(['bk_id']);
                $table->dropIndex(['dibaca_pada']);
            });
        }

        if (Schema::hasTable('pesan')) {
            Schema::table('pesan', function (Blueprint $table) {
                $table->dropIndex(['laporan_id']);
                $table->dropIndex(['siswa_id']);
                $table->dropIndex(['bk_id']);
                $table->dropIndex(['dibaca_pada']);
            });
        }
    }
};
