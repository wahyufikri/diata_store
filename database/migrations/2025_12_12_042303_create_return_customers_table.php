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
        Schema::create('return_customers', function (Blueprint $table) {
            $table->id('id_return_customer');
            $table->string('no_nota')->unique();
            $table->foreignId('id_barang')->constrained('barang')->references('id_barang')->onUpdate('cascade')->onDelete('cascade');
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_customers');
    }
};
