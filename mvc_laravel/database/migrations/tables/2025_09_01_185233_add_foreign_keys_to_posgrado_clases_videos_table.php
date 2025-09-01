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
        Schema::table('posgrado_clases_videos', function (Blueprint $table) {
            $table->foreign(['id_posgrado_asignacion_horario'], 'fk_posgrado_asignaciones_horarios_posgrado_clases_videos')->references(['id_posgrado_asignacion_horario'])->on('posgrado_asignaciones_horarios')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posgrado_clases_videos', function (Blueprint $table) {
            $table->dropForeign('fk_posgrado_asignaciones_horarios_posgrado_clases_videos');
        });
    }
};
