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
        Schema::create('posgrados_programas', function (Blueprint $table) {
            $table->increments('id_posgrado_programa');
            $table->integer('id_nivel_academico');
            $table->integer('id_carrera');
            $table->integer('gestion')->nullable();
            $table->string('nombre', 100)->nullable();
            $table->integer('id_modalidad');
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->date('fecha_inicio_inscrito')->nullable();
            $table->date('fecha_fin_inscrito')->nullable();
            $table->integer('numero_max_cuotas')->nullable();
            $table->string('documento', 500)->nullable();
            $table->float('costo_total')->nullable();
            $table->text('formato_contrato')->nullable();
            $table->text('formato_contrato_docente')->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posgrados_programas');
    }
};
