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
        Schema::create('comunicaciones', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_documento', 50); // 'memo', 'oficio', 'nota_entrega', 'nota_retiro'
            $table->string('numero_documento')->unique()->nullable(); // Para oficios/memos con numeración, o NULL si no aplica
            $table->date('fecha_emision');
            $table->text('asunto')->nullable(); // Asunto del memo/oficio
            $table->longText('contenido')->nullable(); // Cuerpo principal del documento (para memos/oficios complejos, o para notas si es necesario)

            // Campos para Notas de Entrega/Retiro (relación con Persona y Beneficio)
            $table->foreignId('persona_id')->nullable()->constrained('personas')->onDelete('set null');
            $table->foreignId('beneficio_id')->nullable()->constrained('beneficios')->onDelete('set null');
            $table->date('fecha_efectiva_beneficio')->nullable(); // Fecha de entrega/retiro real del beneficio
            $table->integer('cantidad_entregada')->nullable(); // Nuevo campo para la cantidad de ítems

            // Campos para referencia interna
            $table->string('firmante')->nullable(); // Quién firma el documento
            $table->string('destinatario')->nullable(); // A quién va dirigido (si aplica)
            $table->string('estado_documento')->default('borrador'); // borrador, finalizado, anulado

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comunicaciones');
    }
};
