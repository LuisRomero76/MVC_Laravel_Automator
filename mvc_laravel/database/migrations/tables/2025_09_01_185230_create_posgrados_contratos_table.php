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
        Schema::create('posgrados_contratos', function (Blueprint $table) {
            $table->increments('id_posgrado_contrato');
            $table->integer('id_cuenta_cargo_posgrado');
            $table->integer('id_persona_alumno_posgrado');
            $table->integer('numero_cuotas')->nullable();
            $table->integer('id_persona_director_posgrado');
            $table->integer('id_persona_facultad_administrador');
            $table->integer('id_persona_decano');
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posgrados_contratos');
    }
};
