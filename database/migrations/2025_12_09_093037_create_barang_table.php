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
        Schema::create('barang', function (Blueprint $table) {
            $table->id('id_barang');
            $table->string('kode_barang', 20)->unique();
            $table->string('nama_barang', 50);
            $table->foreignId('id_kategori_barang')->nullable()->constrained('kategori_barang')->references('id_kategori_barang')->onUpdate('cascade')->onDelete('set null');
            $table->foreignId('id_satuan')->nullable()->constrained('satuan')->references('id_satuan')->onUpdate('cascade')->onDelete('set null');
            $table->decimal('harga_beli', 15, 2);
            $table->decimal('harga_jual', 15, 2);
            $table->foreignId('id_kategori_penjualan')->nullable()->constrained('kategori_penjualans')->references('id_ktg_penjualan')->onUpdate('cascade')->onDelete('set null');
            $table->decimal('persentase_keuntungan', 5, 2);
            $table->decimal('harga_grosir', 15, 2);
            $table->decimal('diskon', 5, 2)->nullable();
            $table->date('tanggal_masuk');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
