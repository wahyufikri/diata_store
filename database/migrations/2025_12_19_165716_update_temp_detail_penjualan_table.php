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
        Schema::table('temp_detail_penjualan', function (Blueprint $table) {
            $table->dropUnique('temp_detail_penjualan_id_user_cart_key_id_barang_unique');
            $table->unique(['id_user','cart_key','id_barang','harga_jual','diskon'], 'temp_detail_penjualan_unique_item');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('temp_detail_penjualan', function (Blueprint $table) {
            $table->dropUnique('temp_detail_penjualan_unique_item');
            $table->unique(['id_user','cart_key','id_barang'], 'temp_detail_penjualan_id_user_cart_key_id_barang_unique');
        });
    }
};
