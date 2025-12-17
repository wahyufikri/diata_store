<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cicilan_pembayaran', function (Blueprint $table) {
            $table->id('id_cicilan');
            $table->unsignedBigInteger('id_pembelian');
            $table->date('tanggal_bayar');
            $table->decimal('jumlah_bayar', 15, 2);
            $table->string('keterangan')->nullable(); // DP / Cicilan ke-1
            $table->timestamps();

            $table->foreign('id_pembelian')
                  ->references('id_pembelian')
                  ->on('pembelian')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cicilan_pembayaran');
    }
};

