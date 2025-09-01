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
        Schema::table('facultades_edificios', function (Blueprint $table) {
            $table->foreign(['id_edificio'], 'fk_edificios_facultades_edificios')->references(['id_edificio'])->on('edificios')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_facultad'], 'fk_facultades_facultades_edificios')->references(['id_facultad'])->on('facultades')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facultades_edificios', function (Blueprint $table) {
            $table->dropForeign('fk_edificios_facultades_edificios');
            $table->dropForeign('fk_facultades_facultades_edificios');
        });
    }
};
