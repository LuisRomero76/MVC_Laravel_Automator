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
        Schema::create('carreras', function (Blueprint $table) {
            $table->increments('id_carrera');
            $table->integer('id_facultad');
            $table->integer('id_modalidad');
            $table->integer('id_carrera_nivel_academico');
            $table->integer('id_sede');
            $table->string('nombre', 50);
            $table->string('nombre_abreviado', 50)->nullable();
            $table->date('fecha_aprobacion_curriculo')->nullable();
            $table->date('fecha_creacion')->nullable();
            $table->string('resolucion')->nullable();
            $table->string('direccion', 150)->nullable();
            $table->string('latitud', 50)->nullable();
            $table->string('longitud', 50)->nullable();
            $table->string('fax', 20)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('telefono_interno', 100)->nullable();
            $table->string('casilla', 12)->nullable();
            $table->string('email', 30)->nullable();
            $table->string('sitio_web', 50)->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carreras');
    }
};
