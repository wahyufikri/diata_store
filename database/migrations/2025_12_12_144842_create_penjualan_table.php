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
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id('id_penjualan');
            $table->unsignedBigInteger('id_user')->nullable();
            $table->foreign('id_user')->references('id')->on('users')->onDelete('set null');
            $table->string('no_nota',50)->unique();
            $table->date('tanggal');
            $table->unsignedBigInteger('id_barang')->nullable();
            $table->foreign('id_barang')->references('id_barang')->on('barang')->onDelete('set null');
            $table->unsignedBigInteger('id_member')->nullable();
            $table->foreign('id_member')->references('id_member')->on('member')->onDelete('set null');
            $table->unsignedBigInteger('id_ktg_pembayaran')->nullable();
            $table->foreign('id_ktg_pembayaran')->references('id_ktg_pembayaran')->on('ktg_pembayaran')->onDelete('set null');
            $table->decimal('diskon',8,2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
