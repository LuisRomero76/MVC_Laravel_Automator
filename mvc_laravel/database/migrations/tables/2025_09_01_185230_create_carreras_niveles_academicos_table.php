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
        Schema::create('carreras_niveles_academicos', function (Blueprint $table) {
            $table->increments('id_carrera_nivel_academico');
            $table->string('nombre', 35)->nullable();
            $table->string('descripcion', 350)->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carreras_niveles_academicos');
    }
};
