<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('laporan_harian_kasir', function (Blueprint $table) {
            $table->dropForeign(['id_user']);

            $table->dropUnique('unique_user_tanggal');

            $table->foreign('id_user')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan_harian_kasir', function (Blueprint $table) {
            $table->dropForeign(['id_user']);

            $table->unique(['id_user', 'tanggal'], 'unique_user_tanggal');

            $table->foreign('id_user')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }
};
