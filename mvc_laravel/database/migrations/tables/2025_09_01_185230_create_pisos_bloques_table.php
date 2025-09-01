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
        Schema::create('pisos_bloques', function (Blueprint $table) {
            $table->increments('id_piso_bloque');
            $table->integer('id_bloque')->nullable();
            $table->integer('id_piso')->nullable();
            $table->string('nombre', 30)->nullable();
            $table->integer('cantidad_ambientes')->nullable();
            $table->string('imagen', 200)->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pisos_bloques');
    }
};
