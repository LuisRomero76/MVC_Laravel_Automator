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
        Schema::create('posgrado_asignaciones_horarios', function (Blueprint $table) {
            $table->increments('id_posgrado_asignacion_horario');
            $table->integer('id_posgrado_asignacion_docente');
            $table->integer('id_ambiente');
            $table->integer('id_dia');
            $table->integer('id_hora_clase');
            $table->string('clase_link')->nullable();
            $table->string('clase_descripcion', 500)->nullable();
            $table->date('fecha_registro')->nullable()->default(DB::raw("now()"));
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posgrado_asignaciones_horarios');
    }
};
