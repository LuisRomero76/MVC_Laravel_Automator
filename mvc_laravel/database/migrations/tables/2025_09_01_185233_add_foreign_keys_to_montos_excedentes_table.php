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
        Schema::table('montos_excedentes', function (Blueprint $table) {
            $table->foreign(['id_posgrado_transaccion_detalle'], 'fk_montos_excedentes_posgrados_transacciones')->references(['id_posgrado_transaccion_detalle'])->on('posgrados_transacciones_detalles')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('montos_excedentes', function (Blueprint $table) {
            $table->dropForeign('fk_montos_excedentes_posgrados_transacciones');
        });
    }
};
