<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('personas_alumnos', function (Blueprint $table) {
            $table->increments('id_persona_alumno');
            $table->integer('id_persona');
            $table->integer('id_carrera');
            $table->date('fecha')->nullable()->default(DB::raw("now()"));
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas_alumnos');
    }
};
