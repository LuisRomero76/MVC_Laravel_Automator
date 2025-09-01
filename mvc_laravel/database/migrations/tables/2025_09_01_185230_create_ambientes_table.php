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
        Schema::create('ambientes', function (Blueprint $table) {
            $table->increments('id_ambiente');
            $table->integer('id_piso_bloque')->nullable();
            $table->integer('id_tipo_ambiente')->nullable();
            $table->string('nombre', 30)->nullable();
            $table->string('codigo', 30)->nullable();
            $table->integer('capacidad')->nullable();
            $table->float('metro_cuadrado')->nullable();
            $table->string('imagen_exterior')->nullable();
            $table->string('imagen_interior')->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ambientes');
    }
};
