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
        Schema::table('posgrado_calificaciones', function (Blueprint $table) {
            $table->foreign(['id_posgrado_asignacion_docente'], 'fk_posgrado_asignaciones_docentes_posgrado_calificaciones')->references(['id_posgrado_asignacion_docente'])->on('posgrado_asignaciones_docentes')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_persona_alumno_posgrado'], 'fk_posgrado_personas_alumnos_posgrado_calificaciones')->references(['id_persona_alumno_posgrado'])->on('personas_alumnos_posgrados')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posgrado_calificaciones', function (Blueprint $table) {
            $table->dropForeign('fk_posgrado_asignaciones_docentes_posgrado_calificaciones');
            $table->dropForeign('fk_posgrado_personas_alumnos_posgrado_calificaciones');
        });
    }
};
