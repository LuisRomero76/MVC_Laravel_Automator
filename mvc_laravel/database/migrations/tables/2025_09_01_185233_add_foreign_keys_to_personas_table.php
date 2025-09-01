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
        Schema::table('personas', function (Blueprint $table) {
            $table->foreign(['id_emision_cedula'], 'fk_emision_cedulas_personas')->references(['id_emision_cedula'])->on('emision_cedulas')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_estado_civil'], 'fk_estados_civiles_personas')->references(['id_estado_civil'])->on('estados_civiles')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_grupo_sanguineo'], 'fk_grupos_sanguineos_personas')->references(['id_grupo_sanguineo'])->on('grupos_sanguineos')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_localidad'], 'fk_localidades_personas')->references(['id_localidad'])->on('localidades')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_sexo'], 'fk_sexos_personas')->references(['id_sexo'])->on('sexos')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personas', function (Blueprint $table) {
            $table->dropForeign('fk_emision_cedulas_personas');
            $table->dropForeign('fk_estados_civiles_personas');
            $table->dropForeign('fk_grupos_sanguineos_personas');
            $table->dropForeign('fk_localidades_personas');
            $table->dropForeign('fk_sexos_personas');
        });
    }
};
