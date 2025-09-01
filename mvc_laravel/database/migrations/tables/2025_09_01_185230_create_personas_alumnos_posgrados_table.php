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
        Schema::create('personas_alumnos_posgrados', function (Blueprint $table) {
            $table->increments('id_persona_alumno_posgrado');
            $table->integer('id_persona');
            $table->integer('id_posgrado_programa');
            $table->date('fecha')->nullable();
            $table->string('inscrito', 1)->nullable()->default('0');
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas_alumnos_posgrados');
    }
};
