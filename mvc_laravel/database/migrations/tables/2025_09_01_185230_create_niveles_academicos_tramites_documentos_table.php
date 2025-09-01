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
        Schema::create('niveles_academicos_tramites_documentos', function (Blueprint $table) {
            $table->increments('id_nivel_academico_tramite_documento');
            $table->integer('id_nivel_academico');
            $table->integer('id_tramite_documento');
            $table->timestamp('fecha')->nullable()->default(DB::raw("now()"));
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('niveles_academicos_tramites_documentos');
    }
};
