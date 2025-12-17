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
        Schema::create('detail_return_suppliers', function (Blueprint $table) {
            $table->increments('id_dtl_return_supplier');
            $table->unsignedInteger('id_return_supplier');
            $table->unsignedBigInteger('id_barang');
            $table->integer('qty');
            $table->decimal('harga', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();

            $table->foreign('id_return_supplier')
                ->references('id_return_supplier')->on('return_suppliers')->onDelete('cascade');

            $table->foreign('id_barang')
                ->references('id_barang')->on('barang')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_return_suppliers');
    }
};
