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
        Schema::create('posgrado_asignaciones_docentes', function (Blueprint $table) {
            $table->increments('id_posgrado_asignacion_docente');
            $table->integer('id_persona_docente');
            $table->integer('id_posgrado_materia');
            $table->integer('id_posgrado_tipo_evaluacion_nota')->nullable()->default(0);
            $table->integer('id_gestion_periodo');
            $table->string('tipo_calificacion', 3)->nullable()->default('N');
            $table->string('grupo', 3)->nullable();
            $table->integer('cupo_maximo_estudiante')->nullable()->default(0);
            $table->string('finaliza_planilla_calificacion', 1)->nullable()->default('N');
            $table->timestamp('fecha_limite_examen_final')->nullable();
            $table->timestamp('fecha_limite_nota_2da_instancia')->nullable();
            $table->timestamp('fecha_limite_nota_examen_mesa')->nullable();
            $table->timestamp('fecha_finalizacion_planilla')->nullable()->default(DB::raw("now()"));
            $table->string('hash', 500)->nullable();
            $table->string('codigo_barras', 500)->nullable();
            $table->string('codigo_qr', 500)->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posgrado_asignaciones_docentes');
    }
};
