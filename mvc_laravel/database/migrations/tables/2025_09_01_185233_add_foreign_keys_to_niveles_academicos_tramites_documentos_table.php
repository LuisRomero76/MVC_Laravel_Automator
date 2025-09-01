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
        Schema::table('niveles_academicos_tramites_documentos', function (Blueprint $table) {
            $table->foreign(['id_nivel_academico'], 'fk_niveles_academicos_niveles_academicos_tramites_documentos')->references(['id_nivel_academico'])->on('niveles_academicos')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_tramite_documento'], 'fk_tramites_documentos_niveles_academicos_tramites_documentos')->references(['id_tramite_documento'])->on('tramites_documentos')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('niveles_academicos_tramites_documentos', function (Blueprint $table) {
            $table->dropForeign('fk_niveles_academicos_niveles_academicos_tramites_documentos');
            $table->dropForeign('fk_tramites_documentos_niveles_academicos_tramites_documentos');
        });
    }
};
