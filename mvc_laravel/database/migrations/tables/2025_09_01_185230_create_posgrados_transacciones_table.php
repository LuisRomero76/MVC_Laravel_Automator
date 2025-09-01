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
        Schema::create('posgrados_transacciones', function (Blueprint $table) {
            $table->increments('id_posgrado_transaccion');
            $table->integer('id_posgrado_contrato');
            $table->integer('id_persona_alumno_posgrado');
            $table->date('fecha_transaccion')->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posgrados_transacciones');
    }
};
