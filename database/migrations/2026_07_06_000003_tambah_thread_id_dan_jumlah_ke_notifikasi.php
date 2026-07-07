<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifikasi', function (Blueprint $table) {
            if (! Schema::hasColumn('notifikasi', 'thread_id')) {
                $table->foreignId('thread_id')->nullable()->constrained('topik_komunitas')->cascadeOnDelete()->after('isi');
            }
            if (! Schema::hasColumn('notifikasi', 'jumlah')) {
                $table->integer('jumlah')->default(1)->after('thread_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('notifikasi', function (Blueprint $table) {
            if (Schema::hasColumn('notifikasi', 'thread_id')) {
                $table->dropConstrainedForeignId('thread_id');
            }
            if (Schema::hasColumn('notifikasi', 'jumlah')) {
                $table->dropColumn('jumlah');
            }
        });
    }
};
