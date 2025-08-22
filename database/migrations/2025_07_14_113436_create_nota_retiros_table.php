<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Ejecuta las migraciones.
     */
    public function up(): void
    {
        // Crea la tabla 'nota_retiros'
        Schema::create('nota_retiros', function (Blueprint $table) {
            $table->id(); // Columna ID autoincremental (clave primaria)

            // Clave foránea para la persona que retira el beneficio
            // 'constrained('personas')' asume que tu tabla de personas se llama 'personas'
            // 'onDelete('cascade')' significa que si se elimina una persona, sus notas de retiro también se eliminan
            $table->foreignId('persona_id')->constrained('personas')->onDelete('cascade');

            // Clave foránea para el beneficio que se retira
            // 'constrained('beneficios')' asume que tu tabla de beneficios se llama 'beneficios'
            // 'onDelete('cascade')' significa que si se elimina un beneficio, sus notas de retiro también se eliminan
            $table->foreignId('beneficio_id')->constrained('beneficios')->onDelete('cascade');

            $table->date('fecha_emision'); // Fecha en que se emite la nota de retiro

            $table->integer('cantidad_entregada'); // Cantidad del beneficio que se retira (ej. 5 Kg, 2 unidades)

            $table->string('firmante'); // Nombre de la persona que firma/procesa la nota (ej. Directora de OAC)

            $table->text('contenido')->nullable(); // Campo para observaciones adicionales o el cuerpo del texto de la nota (puede ser nulo)

            $table->string('motivo_retiro')->nullable(); // Campo opcional para el motivo específico del retiro (puede ser nulo)

            $table->timestamps(); // Columnas 'created_at' y 'updated_at' para control de tiempo
        });
    }

    /**
     * Reverse the migrations.
     * Revierte las migraciones (elimina la tabla).
     */
    public function down(): void
    {
        // Elimina la tabla 'nota_retiros' si existe al revertir la migración
        Schema::dropIfExists('nota_retiros');
    }
};