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
        Schema::table('posgrado_asignaciones_horarios', function (Blueprint $table) {
            $table->foreign(['id_ambiente'], 'fk_ambientes_posgrado_asignaciones_horarios')->references(['id_ambiente'])->on('ambientes')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_dia'], 'fk_dias_posgrado_asignaciones_horarios')->references(['id_dia'])->on('dias')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_hora_clase'], 'fk_horas_clases_posgrado_asignaciones_horarios')->references(['id_hora_clase'])->on('horas_clases')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_posgrado_asignacion_docente'], 'fk_posg_asig_doc_posgrado_asig_horarios')->references(['id_posgrado_asignacion_docente'])->on('posgrado_asignaciones_docentes')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posgrado_asignaciones_horarios', function (Blueprint $table) {
            $table->dropForeign('fk_ambientes_posgrado_asignaciones_horarios');
            $table->dropForeign('fk_dias_posgrado_asignaciones_horarios');
            $table->dropForeign('fk_horas_clases_posgrado_asignaciones_horarios');
            $table->dropForeign('fk_posg_asig_doc_posgrado_asig_horarios');
        });
    }
};
