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
        Schema::create('posgrados_transacciones_detalles_desglose', function (Blueprint $table) {
            $table->increments('id_transaccion_desglose');
            $table->integer('id_posgrado_contrato_detalle');
            $table->integer('id_posgrado_transaccion_detalle');
            $table->float('monto_desglosado')->nullable();
            $table->string('descripcion', 100)->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posgrados_transacciones_detalles_desglose');
    }
};
