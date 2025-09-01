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
        Schema::table('pisos_bloques', function (Blueprint $table) {
            $table->foreign(['id_bloque'], 'fk_bloques_pisos_bloques')->references(['id_bloque'])->on('bloques')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_piso'], 'fk_pisos_pisos_bloques')->references(['id_piso'])->on('pisos')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pisos_bloques', function (Blueprint $table) {
            $table->dropForeign('fk_bloques_pisos_bloques');
            $table->dropForeign('fk_pisos_pisos_bloques');
        });
    }
};
