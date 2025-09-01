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
        Schema::table('menus_principales', function (Blueprint $table) {
            $table->foreign(['id_modulo'], 'fk_modulos_menus_principales')->references(['id_modulo'])->on('modulos')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menus_principales', function (Blueprint $table) {
            $table->dropForeign('fk_modulos_menus_principales');
        });
    }
};
