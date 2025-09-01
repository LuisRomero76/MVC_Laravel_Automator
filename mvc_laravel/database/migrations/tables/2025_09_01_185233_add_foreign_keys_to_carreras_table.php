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
        Schema::table('carreras', function (Blueprint $table) {
            $table->foreign(['id_carrera_nivel_academico'], 'fk_carreras_niveles_academicos_carreras')->references(['id_carrera_nivel_academico'])->on('carreras_niveles_academicos')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_facultad'], 'fk_facultades_carreras')->references(['id_facultad'])->on('facultades')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_modalidad'], 'fk_modalidades_carreras')->references(['id_modalidad'])->on('modalidades')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_sede'], 'fk_sedes_carreras')->references(['id_sede'])->on('sedes')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carreras', function (Blueprint $table) {
            $table->dropForeign('fk_carreras_niveles_academicos_carreras');
            $table->dropForeign('fk_facultades_carreras');
            $table->dropForeign('fk_modalidades_carreras');
            $table->dropForeign('fk_sedes_carreras');
        });
    }
};
