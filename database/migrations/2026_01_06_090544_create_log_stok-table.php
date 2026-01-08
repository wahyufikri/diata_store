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
        Schema::create('log_stoks', function (Blueprint $table) {
            $table->id('id_log_stok');
            $table->unsignedBigInteger('id_barang');
            $table->enum('jenis_mutasi', ['masuk', 'keluar']);
            $table->integer('jumlah_mutasi');
            $table->date('tanggal_mutasi');
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])
                  ->default('pending');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_stoks');
    }
};
