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
        Schema::create('pembelian', function (Blueprint $table) {
            $table->id('id_pembelian', 50);
            $table->unsignedBigInteger('id_user');
            $table->string('no_nota')->unique();
            $table->date('tanggal');
            $table->unsignedBigInteger('id_supplier');
            $table->decimal('diskon', 5, 2)->default(0); // %
            $table->decimal('ppn', 5, 2)->default(0);    // %
            $table->timestamps();

            $table->foreign('id_user')->references('id')->on('users');
            $table->foreign('id_supplier')->references('id_supplier')->on('supliers');

        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembelians');
    }
};
