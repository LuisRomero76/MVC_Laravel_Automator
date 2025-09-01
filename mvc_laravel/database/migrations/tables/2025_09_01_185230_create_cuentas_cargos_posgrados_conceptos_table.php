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
        Schema::create('cuentas_cargos_posgrados_conceptos', function (Blueprint $table) {
            $table->increments('id_cuenta_cargo_posgrado_concepto');
            $table->integer('id_cuenta_cargo_posgrado');
            $table->integer('id_cuenta_concepto');
            $table->string('tiene_descuento', 1)->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuentas_cargos_posgrados_conceptos');
    }
};
