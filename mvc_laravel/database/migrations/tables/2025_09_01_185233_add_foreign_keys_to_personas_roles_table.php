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
        Schema::table('personas_roles', function (Blueprint $table) {
            $table->foreign(['id_persona'], 'fk_personas_personas_roles')->references(['id_persona'])->on('personas')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['id_rol'], 'fk_roles_personas_roles')->references(['id_rol'])->on('roles')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personas_roles', function (Blueprint $table) {
            $table->dropForeign('fk_personas_personas_roles');
            $table->dropForeign('fk_roles_personas_roles');
        });
    }
};
