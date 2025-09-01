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
        Schema::table('cuentas_cargos_posgrados_conceptos', function (Blueprint $table) {
            $table->foreign(['id_cuenta_cargo_posgrado'], 'fk_cuentas_cargos_posgrados_cargos_conceptos')->references(['id_cuenta_cargo_posgrado'])->on('cuentas_cargos_posgrados')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_cuenta_concepto'], 'fk_cuentas_cargos_posgrados_cuentas_cargos_conceptos')->references(['id_cuenta_concepto'])->on('cuentas_conceptos')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cuentas_cargos_posgrados_conceptos', function (Blueprint $table) {
            $table->dropForeign('fk_cuentas_cargos_posgrados_cargos_conceptos');
            $table->dropForeign('fk_cuentas_cargos_posgrados_cuentas_cargos_conceptos');
        });
    }
};
