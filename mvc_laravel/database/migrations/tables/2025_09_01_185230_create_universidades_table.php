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
        Schema::create('universidades', function (Blueprint $table) {
            $table->increments('id_universidad');
            $table->string('nombre', 150)->nullable();
            $table->string('nombre_abreviado', 100)->nullable();
            $table->string('inicial', 50)->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('universidades');
    }
};
