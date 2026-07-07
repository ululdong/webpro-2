<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('komentar_komunitas', function (Blueprint $table) {
            $table->boolean('anonim')->default(false)->after('isi');
        });
    }

    public function down()
    {
        Schema::table('komentar_komunitas', function (Blueprint $table) {
            $table->dropColumn('anonim');
        });
    }
};
