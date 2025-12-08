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
        Schema::create('kategori_penjualans', function (Blueprint $table) {
            $table->id('id_ktg_penjualan');
            $table->string('nama_ktg_penjualan', 255);
            $table->integer('minimum_stok');
            $table->integer('stok_wajib');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategori_penjualans');
    }
};
