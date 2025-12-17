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
        Schema::create('detail_return_customers', function (Blueprint $table) {
            $table->id('id_dtl_return_customer');
            $table->foreignId('id_return_customer')->constrained('return_customers')->references('id_return_customer')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('id_barang')->constrained('barang')->references('id_barang')->onUpdate('cascade')->onDelete('cascade');
            $table->integer('quantity');
            $table->decimal('harga', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_return_customers');
    }
};
