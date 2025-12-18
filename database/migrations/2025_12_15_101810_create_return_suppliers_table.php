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
        Schema::create('return_suppliers', function (Blueprint $table) {
            $table->increments('id_return_supplier');
            $table->string('no_data', 50)->unique();
            $table->unsignedBigInteger('id_supplier');
            $table->date('tanggal');
            $table->decimal('total', 15, 2)->default(0);
            $table->unsignedBigInteger('id_user')->nullable();
            $table->timestamps();
            
            $table->foreign('id_supplier')
                ->references('id_supplier')->on('supliers')->onDelete('restrict');
            
            $table->foreign('id_user')
                ->references('id')->on('users')->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_suppliers');
    }
};
