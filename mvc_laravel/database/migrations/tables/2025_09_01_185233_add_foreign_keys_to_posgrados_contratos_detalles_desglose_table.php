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
        Schema::table('posgrados_contratos_detalles_desglose', function (Blueprint $table) {
            $table->foreign(['id_posgrado_contrato_detalle'], 'fk_contratos_posgrados_contratos_detalles_desglose')->references(['id_posgrado_contrato_detalle'])->on('posgrados_contratos_detalles')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posgrados_contratos_detalles_desglose', function (Blueprint $table) {
            $table->dropForeign('fk_contratos_posgrados_contratos_detalles_desglose');
        });
    }
};
