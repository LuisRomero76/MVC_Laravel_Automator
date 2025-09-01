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
        Schema::table('personas_alumnos_posgrados', function (Blueprint $table) {
            $table->foreign(['id_persona'], 'fk_personas_personas_alumnos_posgrados')->references(['id_persona'])->on('personas')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_posgrado_programa'], 'fk_posgrados_programas_personas_alumnos_posgrados')->references(['id_posgrado_programa'])->on('posgrados_programas')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personas_alumnos_posgrados', function (Blueprint $table) {
            $table->dropForeign('fk_personas_personas_alumnos_posgrados');
            $table->dropForeign('fk_posgrados_programas_personas_alumnos_posgrados');
        });
    }
};
