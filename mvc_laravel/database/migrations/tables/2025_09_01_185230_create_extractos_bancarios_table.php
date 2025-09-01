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
        Schema::create('extractos_bancarios', function (Blueprint $table) {
            $table->increments('id_extracto_bancario');
            $table->string('nombre_completo', 200)->nullable();
            $table->string('carnet_identidad', 20)->nullable();
            $table->string('numero_codigo', 50)->nullable();
            $table->float('monto')->nullable();
            $table->date('fecha')->nullable();
            $table->time('hora')->nullable();
            $table->string('procesando', 1)->nullable()->default('0');
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('extractos_bancarios');
    }
};
