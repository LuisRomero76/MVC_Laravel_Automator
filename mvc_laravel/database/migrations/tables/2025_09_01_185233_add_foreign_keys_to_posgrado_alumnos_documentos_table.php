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
        Schema::table('posgrado_alumnos_documentos', function (Blueprint $table) {
            $table->foreign(['id_nivel_academico_tramite_documento'], 'fk_niveles_academicos_tramites_documentos_documentos')->references(['id_nivel_academico_tramite_documento'])->on('niveles_academicos_tramites_documentos')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_persona_alumno_posgrado'], 'fk_personas_alumnos_posgrado_documentos')->references(['id_persona_alumno_posgrado'])->on('personas_alumnos_posgrados')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posgrado_alumnos_documentos', function (Blueprint $table) {
            $table->dropForeign('fk_niveles_academicos_tramites_documentos_documentos');
            $table->dropForeign('fk_personas_alumnos_posgrado_documentos');
        });
    }
};
