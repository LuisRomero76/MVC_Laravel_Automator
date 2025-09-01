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
        Schema::table('personas_decanos', function (Blueprint $table) {
            $table->foreign(['id_facultad'], 'fk_facultades_id_persona_decano')->references(['id_facultad'])->on('facultades')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_persona'], 'fk_personas_id_persona_decano')->references(['id_persona'])->on('personas')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personas_decanos', function (Blueprint $table) {
            $table->dropForeign('fk_facultades_id_persona_decano');
            $table->dropForeign('fk_personas_id_persona_decano');
        });
    }
};
