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
        Schema::table('localidades', function (Blueprint $table) {
            $table->foreign(['id_provincia'], 'fk_provincias_localidades')->references(['id_provincia'])->on('provincias')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('localidades', function (Blueprint $table) {
            $table->dropForeign('fk_provincias_localidades');
        });
    }
};
