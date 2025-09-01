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
        Schema::create('cuentas_conceptos', function (Blueprint $table) {
            $table->increments('id_cuenta_concepto');
            $table->string('nombre', 150)->nullable();
            $table->string('descripcion', 350)->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuentas_conceptos');
    }
};
