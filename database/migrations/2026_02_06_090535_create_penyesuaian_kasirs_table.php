<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penyesuaian_kasir', function (Blueprint $table) {
            $table->id('id_penyesuaian');

            $table->unsignedBigInteger('id_laporan');
            $table->unsignedBigInteger('id_user');

            $table->bigInteger('nominal'); // nominal penyesuaian
            $table->string('keterangan')->nullable();

            $table->timestamps();

            // Foreign key
            $table->foreign('id_laporan')
                ->references('id_laporan')
                ->on('laporan_harian_kasir')
                ->onDelete('cascade');

            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyesuaian_kasir');
    }
};
