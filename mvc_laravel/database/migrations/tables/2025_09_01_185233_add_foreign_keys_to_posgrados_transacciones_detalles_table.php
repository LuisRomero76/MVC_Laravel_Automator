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
        Schema::table('posgrados_transacciones_detalles', function (Blueprint $table) {
            $table->foreign(['id_posgrado_contrato_detalle'], 'fk_contrato_detalle_transacciones_detalles')->references(['id_posgrado_contrato_detalle'])->on('posgrados_contratos_detalles')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_posgrado_transaccion'], 'fk_transacciones_posgrados_transacciones_detalles')->references(['id_posgrado_transaccion'])->on('posgrados_transacciones')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posgrados_transacciones_detalles', function (Blueprint $table) {
            $table->dropForeign('fk_contrato_detalle_transacciones_detalles');
            $table->dropForeign('fk_transacciones_posgrados_transacciones_detalles');
        });
    }
};
