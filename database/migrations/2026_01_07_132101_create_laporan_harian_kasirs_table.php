<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_harian_kasir', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->unsignedBigInteger('id_user');
            $table->date('tanggal');
            $table->decimal('uang_laci', 15, 2)->default(0);
            $table->decimal('total_konter_cash', 15, 2)->default(0);
            $table->integer('total_member')->default(0);
            $table->decimal('selisih', 15, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->text('lainnya')->nullable();
            $table->timestamps();

            $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
            $table->unique(['id_user', 'tanggal'], 'unique_user_tanggal');
        });

        // Tabel detail per kategori pembayaran
        Schema::create('detail_laporan_harian', function (Blueprint $table) {
            $table->id('id_detail');
            $table->unsignedBigInteger('id_laporan');
            $table->unsignedBigInteger('id_ktg_pembayaran');
            $table->decimal('total_penjualan', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('id_laporan')->references('id_laporan')->on('laporan_harian_kasir')->onDelete('cascade');
            $table->foreign('id_ktg_pembayaran')->references('id_ktg_pembayaran')->on('ktg_pembayaran')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_laporan_harian');
        Schema::dropIfExists('laporan_harian_kasir');
    }
};
