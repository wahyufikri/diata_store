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
        Schema::table('kas_masuks', function (Blueprint $table) {
            $table->dateTime('tanggal')->change();
        });

        Schema::table('kas_keluars', function (Blueprint $table) {
            $table->dateTime('tanggal')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kas_masuks', function (Blueprint $table) {
            $table->date('tanggal')->change();
        });

        Schema::table('kas_keluars', function (Blueprint $table) {
            $table->date('tanggal')->change();
        });
    }
};
