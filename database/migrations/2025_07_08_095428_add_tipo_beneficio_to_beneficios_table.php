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
            // Añade la nueva columna 'tipo_beneficio'
            // Usamos 'string' para almacenar el nombre del tipo (ej. 'Alimento', 'Medicamento')
            // 'nullable()' si permites que algunos beneficios no tengan tipo inicialmente
            // 'after('descripcion')' para colocarla después de la descripción, opcional
            $table->string('tipo_beneficio')->nullable()->after('descripcion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('beneficios', function (Blueprint $table) {
            // Elimina la columna si se revierte la migración
            $table->dropColumn('tipo_beneficio');
        });
    }
}; // <-- ¡Esta llave de cierre y el punto y coma son cruciales!