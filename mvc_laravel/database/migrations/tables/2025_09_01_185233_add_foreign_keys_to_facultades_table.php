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
        Schema::table('facultades', function (Blueprint $table) {
            $table->foreign(['id_area'], 'fk_areas_facultades')->references(['id_area'])->on('areas')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facultades', function (Blueprint $table) {
            $table->dropForeign('fk_areas_facultades');
        });
    }
};
