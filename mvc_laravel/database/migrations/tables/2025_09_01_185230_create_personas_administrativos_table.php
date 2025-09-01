<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('personas_administrativos', function (Blueprint $table) {
            $table->increments('id_persona_administrativo');
            $table->integer('id_persona');
            $table->string('cargo', 150)->nullable();
            $table->date('fecha')->nullable()->default(DB::raw("now()"));
            $table->string('estado', 1)->nullable()->default('S');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas_administrativos');
    }
};
