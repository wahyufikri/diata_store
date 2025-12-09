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
        Schema::create('supliers', function (Blueprint $table) {
            $table->id('id_supplier');
            $table->string('nama_supplier',50);
            $table->string('nama_sales',50);
            $table->string('notelp_sales',15);
            $table->string('alamat',100);
            $table->string('notelp_supplier',15);
            $table->string('noizin_pt',100);
            $table->string('npwp',50)->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supliers');
    }
};
