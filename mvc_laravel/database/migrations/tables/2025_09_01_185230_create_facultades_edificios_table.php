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
        Schema::create('facultades_edificios', function (Blueprint $table) {
            $table->increments('id_facultad_edificio');
            $table->integer('id_facultad')->nullable();
            $table->integer('id_edificio')->nullable();
            $table->date('fecha_asignacion')->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facultades_edificios');
    }
};
