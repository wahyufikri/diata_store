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
        Schema::create('tamu_sales', function (Blueprint $table) {
            $table->id('id_tamu_sales');
            $table->string('nama_sales', 30);
            $table->string('perusahaan', 50);
            $table->string('produk', 20);
            $table->string('no_hp', 15);
            $table->date('tanggal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tamu_sales');
    }
};
