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
        Schema::create('cuentas_cargos_posgrados', function (Blueprint $table) {
            $table->increments('id_cuenta_cargo_posgrado');
            $table->integer('id_posgrado_programa');
            $table->string('nombre', 250)->nullable();
            $table->string('numero_formulario', 250)->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuentas_cargos_posgrados');
    }
};
