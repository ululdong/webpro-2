<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('topik_komunitas', function (Blueprint $table) {
            if (! Schema::hasColumn('topik_komunitas', 'anonim')) {
                $table->boolean('anonim')->default(false)->after('isi')->comment('Jika true, nama penulis disembunyikan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('topik_komunitas', function (Blueprint $table) {
            if (Schema::hasColumn('topik_komunitas', 'anonim')) {
                $table->dropColumn('anonim');
            }
        });
    }
};
