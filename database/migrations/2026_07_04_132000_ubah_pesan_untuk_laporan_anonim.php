<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesan', function (Blueprint $table) {
            $table->foreignId('siswa_id')->nullable()->change();
        });

        DB::statement("ALTER TABLE pesan MODIFY pengirim ENUM('siswa','bk','anonim') NOT NULL");
    }

    public function down(): void
    {
        DB::statement("UPDATE pesan SET pengirim = 'siswa' WHERE pengirim = 'anonim'");
        DB::statement("ALTER TABLE pesan MODIFY pengirim ENUM('siswa','bk') NOT NULL");
    }
};
