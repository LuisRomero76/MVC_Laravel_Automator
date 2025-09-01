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
        Schema::table('posgrados_contratos', function (Blueprint $table) {
            $table->foreign(['id_cuenta_cargo_posgrado'], 'fk_conceptos_cargos_contratos')->references(['id_cuenta_cargo_posgrado'])->on('cuentas_cargos_posgrados')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_persona_alumno_posgrado'], 'fk_personas_alumnos_posgrados_contratos')->references(['id_persona_alumno_posgrado'])->on('personas_alumnos_posgrados')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_persona_decano'], 'fk_personas_decanos_posgrados_contratos')->references(['id_persona_decano'])->on('personas_decanos')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_persona_director_posgrado'], 'fk_personas_diectores_posgrado_posgrados_contratos')->references(['id_persona_director_posgrado'])->on('personas_directores_posgrados')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_persona_facultad_administrador'], 'fk_personas_facultades_adminitradores_posgrados_contratos')->references(['id_persona_facultad_administrador'])->on('personas_facultades_administradores')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posgrados_contratos', function (Blueprint $table) {
            $table->dropForeign('fk_conceptos_cargos_contratos');
            $table->dropForeign('fk_personas_alumnos_posgrados_contratos');
            $table->dropForeign('fk_personas_decanos_posgrados_contratos');
            $table->dropForeign('fk_personas_diectores_posgrado_posgrados_contratos');
            $table->dropForeign('fk_personas_facultades_adminitradores_posgrados_contratos');
        });
    }
};
