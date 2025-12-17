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
            $table->foreignId('id_user')->constrained('users')->references('id')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('id_penjualan')->constrained('penjualan')->references('id_penjualan')->onUpdate('cascade')->onDelete('cascade');
            $table->date('tanggal');
            $table->decimal('total_return', 15, 2)->default(0);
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
