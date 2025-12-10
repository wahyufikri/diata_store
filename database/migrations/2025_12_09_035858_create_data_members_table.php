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
        Schema::create('member', function (Blueprint $table) {
            $table->id('id_member');
            $table->string('kode_member', 15)->unique();
            $table->string('nama_lengkap', 50);
            $table->string('no_telp', 15);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->integer('poin')->nullable();
            $table->date('tanggal_daftar');
            $table->timestamps();

        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_members');
    }
};
