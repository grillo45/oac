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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beneficio_id')->constrained('beneficios')->onDelete('cascade');
            $table->integer('cantidad_movida'); // Cantidad movida (positiva para añadir, negativa para restar)
            $table->string('tipo_movimiento'); // Ej: 'ENTRADA_MANUAL', 'SALIDA_MANUAL', 'ASIGNACION'
            $table->text('observaciones')->nullable(); // Campo para las observaciones
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null'); // Opcional: quién hizo el movimiento
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};