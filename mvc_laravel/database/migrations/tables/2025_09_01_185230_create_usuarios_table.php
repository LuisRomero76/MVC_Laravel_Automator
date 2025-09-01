<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->increments('id_usuario');
            $table->integer('id_persona');
            $table->string('nombreemail', 100)->nullable();
            $table->string('password', 350)->nullable();
            $table->integer('tipo')->nullable();
            $table->date('fecha')->nullable()->default(DB::raw("now()"));
            $table->date('fecha_finalizacion')->nullable();
            $table->string('observacion')->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
