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
        Schema::table('posgrado_asignaciones_docentes', function (Blueprint $table) {
            $table->foreign(['id_gestion_periodo'], 'fk_gestiones_periodos_posgrado_asignaciones_docentes')->references(['id_gestion_periodo'])->on('gestiones_periodos')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_persona_docente'], 'fk_personas_docentes_posgrado_asignaciones_docentes')->references(['id_persona_docente'])->on('personas_docentes')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_posgrado_materia'], 'fk_posgrado_materias_posgrado_asignaciones_docentes')->references(['id_posgrado_materia'])->on('posgrado_materias')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_posgrado_tipo_evaluacion_nota'], 'fk_posgrado_tipos_evaluaciones_notas_posg_asig_doc')->references(['id_posgrado_tipo_evaluacion_nota'])->on('posgrado_tipos_evaluaciones_notas')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posgrado_asignaciones_docentes', function (Blueprint $table) {
            $table->dropForeign('fk_gestiones_periodos_posgrado_asignaciones_docentes');
            $table->dropForeign('fk_personas_docentes_posgrado_asignaciones_docentes');
            $table->dropForeign('fk_posgrado_materias_posgrado_asignaciones_docentes');
            $table->dropForeign('fk_posgrado_tipos_evaluaciones_notas_posg_asig_doc');
        });
    }
};
