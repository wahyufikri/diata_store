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
        Schema::table('supliers', function (Blueprint $table) {
            $table->text('alamat')->nullable()->change();
            $table->string('npwp')->nullable()->change(); 
            $table->string('noizin_pt')->nullable()->change(); 
        });
    }

    public function down(): void
    {
        Schema::table('supliers', function (Blueprint $table) {
            $table->text('alamat')->nullable(false)->change();
            $table->string('npwp')->nullable(false)->change();
            $table->string('noizin_pt')->nullable(false)->change();
        });
    }

};
