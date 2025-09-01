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
        Schema::create('posgrados_contratos_detalles', function (Blueprint $table) {
            $table->increments('id_posgrado_contrato_detalle');
            $table->integer('id_posgrado_contrato');
            $table->integer('id_cuenta_cargo_concepto_posgrado');
            $table->boolean('pagado')->nullable();
            $table->float('monto_pagado')->nullable();
            $table->float('monto_adeudado')->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posgrados_contratos_detalles');
    }
};
