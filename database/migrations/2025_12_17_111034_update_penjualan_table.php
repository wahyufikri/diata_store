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
            $table->renameColumn('diskon', 'diskon_persen');
            $table->decimal('sub_total_pembayaran', 15, 2)->nullable()->after('diskon_persen');
            $table->decimal('diskon_rupiah', 15, 2)->nullable()->after('sub_total_pembayaran');
            $table->decimal('total_pembayaran', 15, 2)->nullable()->after('diskon_rupiah');
            $table->decimal('jumlah_bayar', 15, 2)->nullable()->after('total_pembayaran');
            $table->decimal('kembalian', 15, 2)->nullable()->after('jumlah_bayar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penjualan', function (Blueprint $table) {
            $table->renameColumn('diskon_persen', 'diskon');
            $table->dropColumn([
                'sub_total_pembayaran',
                'diskon_rupiah',
                'total_pembayaran',
                'jumlah_bayar',
                'kembalian',
            ]);
        });
    }
};
