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
        Schema::create('posgrados_transacciones_detalles', function (Blueprint $table) {
            $table->increments('id_posgrado_transaccion_detalle');
            $table->integer('id_posgrado_transaccion');
            $table->integer('id_posgrado_contrato_detalle');
            $table->date('fecha_deposito')->nullable();
            $table->string('numero_deposito', 100)->nullable();
            $table->float('monto_deposito')->nullable();
            $table->string('fotografia_deposito')->nullable();
            $table->string('usado_transaccion', 1)->nullable()->default('0');
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posgrados_transacciones_detalles');
    }
};
