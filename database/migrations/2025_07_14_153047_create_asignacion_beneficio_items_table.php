<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Ejecuta las migraciones para crear la tabla 'asignacion_beneficio_items'.
     */
    public function up(): void
    {
        Schema::create('asignacion_beneficio_items', function (Blueprint $table) {
            $table->id(); // ID único para cada ítem asignado

            // Clave foránea para vincular este ítem a una 'Entrega' específica (la asignación principal)
            // Asumo que tu tabla principal de asignaciones es 'entregas'.
            // Si se elimina la entrega principal, sus ítems también se eliminan (cascade)
            $table->foreignId('entrega_id')->constrained('entregas')->onDelete('cascade');

            // Clave foránea para vincular este ítem a un Beneficio específico
            // Si se elimina un beneficio, los ítems que lo referencian se eliminan (cascade)
            $table->foreignId('beneficio_id')->constrained('beneficios')->onDelete('cascade');

            $table->integer('cantidad'); // Cantidad del beneficio específico en este ítem

            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     * Revierte las migraciones eliminando la tabla 'asignacion_beneficio_items'.
     */
    public function down(): void
    {
        Schema::dropIfExists('asignacion_beneficio_items');
    }
};