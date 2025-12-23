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
            $table->decimal('total_kotor', 15, 2)->nullable(true)->after('kembalian');
            $table->decimal('total_diskon',8,2)->nullable(true)->after('total_kotor');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penjualan', function (Blueprint $table) {
            $table->dropColumn('total_kotor');
            $table->dropColumn('total_diskon');
        });
    }
};
