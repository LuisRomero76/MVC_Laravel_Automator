<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posgrado_clases_videos', function (Blueprint $table) {
            $table->increments('id_posgrado_clase_video');
            $table->integer('id_posgrado_asignacion_horario');
            $table->string('clase_link')->nullable();
            $table->date('clase_fecha')->nullable();
            $table->timestamp('clase_hora_inicio')->nullable();
            $table->timestamp('clase_hora_fin')->nullable();
            $table->timestamp('clase_duracion')->nullable();
            $table->date('fecha_registro')->nullable()->default(DB::raw("now()"));
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posgrado_clases_videos');
    }
};
