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
        Schema::table('roles_menus_principales', function (Blueprint $table) {
            $table->foreign(['id_menu_principal'], 'fk_menus_principales_roles_menus_principales')->references(['id_menu_principal'])->on('menus_principales')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_rol'], 'fk_roles_roles_menus_principales')->references(['id_rol'])->on('roles')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('roles_menus_principales', function (Blueprint $table) {
            $table->dropForeign('fk_menus_principales_roles_menus_principales');
            $table->dropForeign('fk_roles_roles_menus_principales');
        });
    }
};
