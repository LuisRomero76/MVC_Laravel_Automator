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
        Schema::table('posgrados_programas', function (Blueprint $table) {
            $table->foreign(['id_carrera'], 'fk_carreras_programa_posgrado')->references(['id_carrera'])->on('carreras')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_modalidad'], 'fk_modalidades_programa_posgrado')->references(['id_modalidad'])->on('modalidades')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_nivel_academico'], 'fk_nivel_academico_programa_posgrado')->references(['id_nivel_academico'])->on('niveles_academicos')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posgrados_programas', function (Blueprint $table) {
            $table->dropForeign('fk_carreras_programa_posgrado');
            $table->dropForeign('fk_modalidades_programa_posgrado');
            $table->dropForeign('fk_nivel_academico_programa_posgrado');
        });
    }
};
