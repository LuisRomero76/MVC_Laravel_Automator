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
        Schema::table('cuentas_cargos_conceptos_posgrados', function (Blueprint $table) {
            $table->foreign(['id_cuenta_cargo_posgrado_concepto'], 'fk_cuentas_conceptos_posgrados_conceptos_cargos')->references(['id_cuenta_cargo_posgrado_concepto'])->on('cuentas_cargos_posgrados_conceptos')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cuentas_cargos_conceptos_posgrados', function (Blueprint $table) {
            $table->dropForeign('fk_cuentas_conceptos_posgrados_conceptos_cargos');
        });
    }
};
