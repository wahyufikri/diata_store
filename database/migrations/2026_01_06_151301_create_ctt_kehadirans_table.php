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
        Schema::create('ctt_kehadirans', function (Blueprint $table) {
            $table->bigIncrements('id_kehadiran');
            $table->unsignedBigInteger('id_user');
            $table->date('tanggal');
            $table->enum('status', ['izin', 'lembur']);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');

            $table->unique(['id_user', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ctt_kehadirans');
    }
};
