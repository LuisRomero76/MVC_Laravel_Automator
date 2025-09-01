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
        Schema::create('tipos_evaluaciones_notas', function (Blueprint $table) {
            $table->increments('id_tipo_evaluacion_nota');
            $table->string('nombre', 3);
            $table->integer('parcial')->nullable()->default(0);
            $table->integer('practica')->nullable()->default(0);
            $table->integer('laboratorio')->nullable()->default(0);
            $table->integer('examen_final')->nullable()->default(0);
            $table->integer('nota_minima_aprobacion')->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipos_evaluaciones_notas');
    }
};
