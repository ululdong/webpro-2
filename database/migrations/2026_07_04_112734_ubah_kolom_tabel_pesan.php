<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Aplikasi ini memakai dua tabel akun: siswa dan bk.
        // Struktur pesan lama sudah sesuai dengan dua guard tersebut.
    }

    public function down(): void
    {
        //
    }
};
