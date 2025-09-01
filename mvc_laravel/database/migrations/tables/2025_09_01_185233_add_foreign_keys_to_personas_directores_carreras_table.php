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
        Schema::table('personas_directores_carreras', function (Blueprint $table) {
            $table->foreign(['id_carrera'], 'fk_carreras_personas_directores_carreras')->references(['id_carrera'])->on('carreras')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_persona'], 'fk_personas_personas_directores_carreras')->references(['id_persona'])->on('personas')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personas_directores_carreras', function (Blueprint $table) {
            $table->dropForeign('fk_carreras_personas_directores_carreras');
            $table->dropForeign('fk_personas_personas_directores_carreras');
        });
    }
};
