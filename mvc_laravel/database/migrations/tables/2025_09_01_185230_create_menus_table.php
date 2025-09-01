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
        Schema::create('menus', function (Blueprint $table) {
            $table->increments('id_menu');
            $table->integer('id_menu_principal');
            $table->string('nombre', 250);
            $table->string('directorio', 350);
            $table->string('icono', 70)->nullable();
            $table->string('imagen', 150)->nullable();
            $table->string('color', 25)->nullable();
            $table->integer('orden')->nullable();
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
