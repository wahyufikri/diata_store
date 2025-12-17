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
        Schema::create('temp_detail_penjualan', function (Blueprint $table) {
            $table->id('id_temp_detail');
            $table->unsignedBigInteger('id_user');
            $table->string('cart_key', 36); // UUID
            $table->unsignedBigInteger('id_barang');
            $table->integer('qty');
            $table->bigInteger('harga_jual');
            $table->bigInteger('diskon')->default(0);
            $table->bigInteger('subtotal');
            $table->timestamps();

            $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_barang')->references('id_barang')->on('barang')->onDelete('restrict');

            $table->unique(['id_user', 'cart_key', 'id_barang']);
            $table->index(['id_user', 'cart_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temp_detail_penjualan');
    }
};
