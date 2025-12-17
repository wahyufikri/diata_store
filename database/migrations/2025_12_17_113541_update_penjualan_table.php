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
        Schema::table('penjualan', function (Blueprint $table) {
            $table->decimal('sub_total_pembayaran', 15, 2)->nullable(false)->change();
            $table->decimal('total_pembayaran', 15, 2)->nullable(false)->change();
            $table->decimal('jumlah_bayar', 15, 2)->nullable(false)->change();
            $table->decimal('kembalian', 15, 2)->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penjualan', function (Blueprint $table) {
            $table->decimal('sub_total_pembayaran', 15, 2)->nullable('false')->change();
            $table->decimal('total_pembayaran', 15, 2)->nullable('false')->change();
            $table->decimal('jumlah_bayar', 15, 2)->nullable('false')->change();
            $table->decimal('kembalian', 15, 2)->nullable('false')->change();
        });
    }
};
