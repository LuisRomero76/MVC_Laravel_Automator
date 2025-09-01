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
        Schema::table('posgrados_contratos_detalles', function (Blueprint $table) {
            $table->foreign(['id_posgrado_contrato'], 'fk_contratos_posgrados_contratos_detalles')->references(['id_posgrado_contrato'])->on('posgrados_contratos')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_cuenta_cargo_concepto_posgrado'], 'fk_cuentas_cargos_posgrados_contratos_detalles')->references(['id_cuenta_cargo_concepto_posgrado'])->on('cuentas_cargos_conceptos_posgrados')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posgrados_contratos_detalles', function (Blueprint $table) {
            $table->dropForeign('fk_contratos_posgrados_contratos_detalles');
            $table->dropForeign('fk_cuentas_cargos_posgrados_contratos_detalles');
        });
    }
};
