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
        Schema::table('personas', function (Blueprint $table) {
            // Añade la columna 'cargo' después de 'telefono' (o la columna que prefieras)
            // Es nullable porque no todas las personas podrían tener un cargo específico.
            $table->string('cargo')->nullable()->after('telefono');

            // Añade la columna 'dependencia' después de 'cargo'
            // También es nullable por la misma razón.
            $table->string('dependencia')->nullable()->after('cargo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personas', function (Blueprint $table) {
            // Para revertir la migración, eliminamos las columnas añadidas
            $table->dropColumn('cargo');
            $table->dropColumn('dependencia');
        });
    }
};