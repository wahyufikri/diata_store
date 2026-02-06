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
        Schema::table('laporan_harian_kasir', function (Blueprint $table) {
            $table->bigInteger('selisih_awal')
                  ->after('total_konter_cash')
                  ->comment('Selisih sebelum penyesuaian');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan_harian_kasir', function (Blueprint $table) {
            $table->dropColumn('selisih_awal');
        });
    }
};
