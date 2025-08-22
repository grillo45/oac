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
        Schema::create('historicos', function (Blueprint $table) {
            $table->id();

            $table->date('fecha_entrega');
            $table->unsignedBigInteger('persona_id');
            $table->unsignedBigInteger('beneficio_id');
            //$table->string('oac', 50);


            $table->foreign('persona_id')
                ->references('id')
                ->on('personas')
                ->CascadeonUpdate('cascade')
                ->CascadeOnDelete('restricted');


            $table->foreign('beneficio_id')
                ->references('id')
                ->on('beneficios')
                ->CascadeonUpdate('cascade')
                ->CascadeOnDelete('restricted');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historicos');
    }
};
