<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_penjualan', function (Blueprint $table) {
            $table->id('id_dtl_penjualan');
            $table->foreignId('id_penjualan')->constrained('penjualan', 'id_penjualan')->restrictOnDelete()->restrictOnUpdate();
            $table->unsignedBigInteger('id_barang')->nullable();
            $table->foreign('id_barang')->references('id_barang')->on('barang')->onDelete('set null')->onUpdate('cascade');
            $table->integer('qty');
            $table->decimal('harga_jual', 15, 2);
            $table->decimal('diskon', 8, 2)->nullable();
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_penjualan');
    }
};
