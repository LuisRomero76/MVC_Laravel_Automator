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
        Schema::create('personas_directores_carreras', function (Blueprint $table) {
            $table->increments('id_persona_director_carrera');
            $table->integer('id_carrera');
            $table->integer('id_persona');
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->string('resolucion')->nullable();
            $table->string('firma_digital')->nullable();
            $table->string('observacion')->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas_directores_carreras');
    }
};
