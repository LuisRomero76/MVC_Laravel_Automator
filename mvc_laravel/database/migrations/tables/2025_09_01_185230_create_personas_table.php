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
        Schema::create('personas', function (Blueprint $table) {
            $table->increments('id_persona');
            $table->integer('id_localidad');
            $table->string('numero_identificacion_personal', 15)->nullable();
            $table->integer('id_emision_cedula');
            $table->string('paterno', 20);
            $table->string('materno', 20)->nullable();
            $table->string('nombres', 65);
            $table->integer('id_sexo');
            $table->integer('id_grupo_sanguineo');
            $table->date('fecha_nacimiento')->nullable();
            $table->string('direccion', 60)->nullable();
            $table->string('latitud', 30)->nullable();
            $table->string('longitud', 30)->nullable();
            $table->string('telefono_celular', 12)->nullable();
            $table->string('telefono_fijo', 12)->nullable();
            $table->string('zona', 50)->nullable();
            $table->integer('id_estado_civil');
            $table->string('email', 50)->nullable();
            $table->string('fotografia')->nullable()->default('default.jpg');
            $table->string('abreviacion_titulo', 10)->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
