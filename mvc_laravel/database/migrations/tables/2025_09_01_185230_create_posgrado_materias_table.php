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
        Schema::create('posgrado_materias', function (Blueprint $table) {
            $table->increments('id_posgrado_materia');
            $table->integer('id_posgrado_programa');
            $table->integer('id_posgrado_nivel');
            $table->string('sigla', 6);
            $table->string('nombre', 100);
            $table->integer('nivel_curso')->nullable();
            $table->integer('cantidad_hora_teorica')->nullable()->default(0);
            $table->integer('cantidad_hora_practica')->nullable()->default(0);
            $table->integer('cantidad_hora_laboratorio')->nullable()->default(0);
            $table->integer('cantidad_hora_plataforma')->nullable()->default(0);
            $table->integer('cantidad_hora_virtual')->nullable()->default(0);
            $table->integer('cantidad_credito')->nullable()->default(0);
            $table->string('color', 7)->nullable()->default('#000000');
            $table->string('icono', 35)->nullable()->default('');
            $table->string('imagen', 250)->nullable()->default('');
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posgrado_materias');
    }
};
