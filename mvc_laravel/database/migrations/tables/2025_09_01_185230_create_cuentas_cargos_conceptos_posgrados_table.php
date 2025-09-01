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
        Schema::create('cuentas_cargos_conceptos_posgrados', function (Blueprint $table) {
            $table->increments('id_cuenta_cargo_concepto_posgrado');
            $table->integer('id_cuenta_cargo_posgrado_concepto');
            $table->float('costo')->nullable();
            $table->integer('porcentaje')->nullable();
            $table->float('descuento')->nullable();
            $table->float('monto_pagar')->nullable();
            $table->date('fecha')->nullable();
            $table->boolean('desglose')->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuentas_cargos_conceptos_posgrados');
    }
};
