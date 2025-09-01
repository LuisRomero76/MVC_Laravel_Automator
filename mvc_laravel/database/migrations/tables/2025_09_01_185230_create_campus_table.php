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
        Schema::create('campus', function (Blueprint $table) {
            $table->increments('id_campu');
            $table->string('nombre', 70)->nullable();
            $table->string('direccion')->nullable();
            $table->string('poligono', 5000)->nullable();
            $table->string('latitud', 30)->nullable();
            $table->string('longitud', 30)->nullable();
            $table->string('imagen')->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campus');
    }
};
