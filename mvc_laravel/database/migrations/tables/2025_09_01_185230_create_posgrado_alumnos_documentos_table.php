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
        Schema::create('posgrado_alumnos_documentos', function (Blueprint $table) {
            $table->increments('id_posgrado_alumno_documento');
            $table->integer('id_persona_alumno_posgrado');
            $table->integer('id_nivel_academico_tramite_documento');
            $table->timestamp('fecha_subida')->nullable()->default(DB::raw("now()"));
            $table->string('archivo', 100)->nullable();
            $table->string('verificado', 1)->nullable()->default('N');
            $table->timestamp('fecha_verificacion')->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posgrado_alumnos_documentos');
    }
};
