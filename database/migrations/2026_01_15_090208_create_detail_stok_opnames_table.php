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
        Schema::create('detail_stok_opnames', function (Blueprint $table) {
            $table->id('id_detail');
            $table->unsignedBigInteger('id_stok_opname');
            $table->unsignedBigInteger('id_barang');

            $table->integer('stok_sistem')->default(0);
            $table->integer('stok_input')->default(0);
            $table->integer('selisih_qty')->default(0);

            // snapshot harga beli saat pengajuan
            $table->decimal('harga_modal', 15, 2)->default(0);

            // selisih rupiah = selisih_qty * harga_modal
            $table->decimal('nilai_selisih', 15, 2)->default(0);

            $table->time('jam')->nullable();
            $table->timestamps();

            $table->unique(['id_stok_opname', 'id_barang']);
            $table->index(['id_stok_opname', 'id_barang']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_stok_opnames');
    }
};
