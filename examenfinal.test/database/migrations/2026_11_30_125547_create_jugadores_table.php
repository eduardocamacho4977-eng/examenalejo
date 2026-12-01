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
        Schema::create('jugadores', function (Blueprint $table) {
            $table->id();
            $table->string('cedula');
            $table->string('nombre');
            $table->string('posiscion');
            $table->string('fecha_nacimiento');
            $table->string('imagen_url');
            $table->string('imagen_public_id');

            // referencia de equipos fk
              $table->unsignedBigInteger('equipo_id')->nullable();

            // Referencia equipos
            $table->foreign('equipo_id')
                ->references('id')
                ->on('equipos')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jugadores');
    }
};
