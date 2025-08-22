<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Este método se ejecuta cuando corres 'php artisan migrate'.
     * Aquí se añade la columna 'dependencia_id' a la tabla 'comunicaciones'.
     */
    public function up(): void
    {
        Schema::table('comunicaciones', function (Blueprint $table) {
            // Añadir la columna dependencia_id
            // Se hace nullable para evitar errores si ya existen registros sin dependencia
            // Se establece una clave foránea con 'dependencias'
            // Si una dependencia se elimina, el 'dependencia_id' en comunicaciones se pondrá a null
            $table->foreignId('dependencia_id')
                  ->nullable()
                  ->constrained('dependencias')
                  ->onDelete('set null');

            // Opcional: Si quieres eliminar la columna persona_id porque ya no la usarás
            // para notas de retiro y quieres limpiar tu tabla.
            // Primero, elimina la clave foránea si existe.
            // if (Schema::hasColumn('comunicaciones', 'persona_id')) {
            //     $table->dropConstrainedForeignId('persona_id');
            //     $table->dropColumn('persona_id');
            // }
        });
    }

    /**
     * Reverse the migrations.
     *
     * Este método se ejecuta cuando corres 'php artisan migrate:rollback'.
     * Aquí se deshacen los cambios realizados en el método 'up()'.
     */
    public function down(): void
    {
        Schema::table('comunicaciones', function (Blueprint $table) {
            // Revertir los cambios en el orden inverso
            // Eliminar la clave foránea 'dependencia_id'
            $table->dropConstrainedForeignId('dependencia_id');
            // Eliminar la columna 'dependencia_id'
            $table->dropColumn('dependencia_id');

            // Opcional: Si eliminaste persona_id en up(), puedes recrearla aquí
            // si es necesario para mantener la consistencia al revertir.
            // $table->foreignId('persona_id')->nullable()->constrained('personas')->onDelete('set null');
        });
    }
};