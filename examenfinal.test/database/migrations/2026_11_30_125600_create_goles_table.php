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
        Schema::create('goles', function (Blueprint $table) {
            $table->id();
            $table->string('minuto');
            $table->string('descripcion');
            $table->string('codigo');
            

            // referencia de jugadores fk
              $table->unsignedBigInteger('jugador_id')->nullable();

            // Referencia jugadores
            $table->foreign('jugador_id')
                ->references('id')
                ->on('jugadores')->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goles');
    }
};
