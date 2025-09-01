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
        Schema::table('bloques', function (Blueprint $table) {
            $table->foreign(['id_edificio'], 'fk_edificios_bloques')->references(['id_edificio'])->on('edificios')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bloques', function (Blueprint $table) {
            $table->dropForeign('fk_edificios_bloques');
        });
    }
};
