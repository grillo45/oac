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
        Schema::table('beneficios', function (Blueprint $table) {
            // Añade la nueva columna 'stock' para el inventario
            // Por defecto será 0, y no puede ser nula.
            $table->integer('stock')->default(0)->after('tipo_beneficio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('beneficios', function (Blueprint $table) {
            // Elimina la columna 'stock' si se revierte la migración
            $table->dropColumn('stock');
        });
    }
};