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
        Schema::create('personas', function (Blueprint $table) {
            $table->id();
            $table->string('nacionalidad');
            $table->string('cedula')->unique();
            $table->string('primer_apellido',100);
            $table->string('segundo_apellido',100)->nullable();
            $table->string('primer_nombre',100);
            $table->string('segundo_nombre',100)->nullable();
            $table->string('consejo_comunal', 100)->nullable();
            $table->string('clap', 100)->nullable();
            $table->string('estado');
            $table->string('municipio');
            $table->string('parroquia');
            $table->integer('carga_adultos');
            $table->integer('carga_menores');
            $table->string('direccion')->nullable();
            $table->string('telefono')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
