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
        Schema::table('posgrados_transacciones', function (Blueprint $table) {
            $table->foreign(['id_persona_alumno_posgrado'], 'fk_personas_alumnos_posgrados_transacciones')->references(['id_persona_alumno_posgrado'])->on('personas_alumnos_posgrados')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_posgrado_contrato'], 'fk_posgrado_contrato_posgrados_transacciones')->references(['id_posgrado_contrato'])->on('posgrados_contratos')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posgrados_transacciones', function (Blueprint $table) {
            $table->dropForeign('fk_personas_alumnos_posgrados_transacciones');
            $table->dropForeign('fk_posgrado_contrato_posgrados_transacciones');
        });
    }
};
