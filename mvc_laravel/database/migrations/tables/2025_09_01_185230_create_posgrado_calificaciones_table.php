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
        Schema::create('posgrado_calificaciones', function (Blueprint $table) {
            $table->increments('id_postgrado_calificacion');
            $table->integer('id_persona_alumno_posgrado');
            $table->integer('id_posgrado_asignacion_docente');
            $table->integer('tipo_programacion')->nullable()->default(0);
            $table->jsonb('control_asistencia')->nullable();
            $table->jsonb('configuracion')->nullable();
            $table->float('calificacion1')->nullable()->default(0);
            $table->float('calificacion2')->nullable()->default(0);
            $table->float('calificacion3')->nullable()->default(0);
            $table->float('calificacion4')->nullable()->default(0);
            $table->float('calificacion5')->nullable()->default(0);
            $table->float('calificacion6')->nullable()->default(0);
            $table->float('calificacion7')->nullable()->default(0);
            $table->float('calificacion8')->nullable()->default(0);
            $table->float('calificacion9')->nullable()->default(0);
            $table->float('calificacion10')->nullable()->default(0);
            $table->float('calificacion11')->nullable()->default(0);
            $table->float('calificacion12')->nullable()->default(0);
            $table->float('calificacion13')->nullable()->default(0);
            $table->float('calificacion14')->nullable()->default(0);
            $table->float('calificacion15')->nullable()->default(0);
            $table->float('calificacion16')->nullable()->default(0);
            $table->float('calificacion17')->nullable()->default(0);
            $table->float('calificacion18')->nullable()->default(0);
            $table->float('calificacion19')->nullable()->default(0);
            $table->float('calificacion20')->nullable()->default(0);
            $table->float('nota_final')->nullable()->default(0);
            $table->float('nota_2da_instancia')->nullable()->default(0);
            $table->float('nota_examen_mesa')->nullable()->default(0);
            $table->string('observacion', 1)->nullable()->default('R');
            $table->string('tipo', 1)->nullable()->default('N');
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posgrado_calificaciones');
    }
};
