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
        Schema::table('kas_masuks', function (Blueprint $table) {
            $table->foreignId('id_penjualan')
                  ->nullable()
                  ->after('id')
                  ->constrained('penjualan')
                  ->references('id_penjualan')
                  ->onDelete('cascade');
        });

        Schema::table('kas_keluars', function (Blueprint $table) {
            $table->foreignId('id_cicilan')
                  ->nullable()
                  ->after('id')
                  ->constrained('cicilan_pembayaran')
                  ->references('id_cicilan')
                  ->onDelete('cascade');

            $table->foreignId('id_lainnya')
                  ->nullable()
                  ->after('id_cicilan')
                  ->constrained('biaya_lainnya')
                  ->references('id_lainnya')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kas_masuks', function (Blueprint $table) {
            $table->dropForeign(['id_penjualan']);
            $table->dropColumn('id_penjualan');
        });

        Schema::table('kas_keluars', function (Blueprint $table) {
            $table->dropForeign(['id_cicilan']);
            $table->dropForeign(['id_lainnya']);
            $table->dropColumn(['id_cicilan', 'id_lainnya']);
        });
    }
};
