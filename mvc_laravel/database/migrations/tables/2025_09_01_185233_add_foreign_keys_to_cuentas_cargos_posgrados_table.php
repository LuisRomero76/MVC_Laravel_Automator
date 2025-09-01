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
        Schema::table('cuentas_cargos_posgrados', function (Blueprint $table) {
            $table->foreign(['id_posgrado_programa'], 'fk_posgrados_programas_cuentas_cargos_posgrados')->references(['id_posgrado_programa'])->on('posgrados_programas')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cuentas_cargos_posgrados', function (Blueprint $table) {
            $table->dropForeign('fk_posgrados_programas_cuentas_cargos_posgrados');
        });
    }
};
