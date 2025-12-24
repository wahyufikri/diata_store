<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nota_counter', function (Blueprint $table) {
            $table->id('id_nota_counter');

            $table->unsignedBigInteger('user_id');
            $table->date('tanggal');
            $table->unsignedInteger('counter')->default(0);

            $table->timestamps();

            // FK user (opsional tapi bagus)
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            // ✅ kunci utama anti-duplikat counter per user per tanggal
            $table->unique(['user_id', 'tanggal'], 'nota_counter_user_tanggal_unique');

            // (opsional) index bantu query
            $table->index(['tanggal'], 'nota_counter_tanggal_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nota_counter');
    }
};
