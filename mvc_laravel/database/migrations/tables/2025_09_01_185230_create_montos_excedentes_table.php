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
        Schema::create('montos_excedentes', function (Blueprint $table) {
            $table->increments('id_monto_exedente');
            $table->integer('id_posgrado_transaccion_detalle');
            $table->float('monto_excedente')->nullable();
            $table->string('procesando', 1)->nullable()->default('0');
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('montos_excedentes');
    }
};
