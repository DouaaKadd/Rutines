<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migració de la taula exercicis.
 *
 * Cada exercici pertany a una categoria (relació N:1).
 * Després, a la taula pivot exercici_rutina, els exercicis es relacionen amb les rutines (M:N).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercicis', function (Blueprint $table) {
            $table->id();

            // Clau forana cap a categorias (relació N:1).
            // Si s'esborra una categoria, també s'esborren els seus exercicis.
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');

            $table->string('nom');
            $table->text('descripcio');

            // El camp imatge és null perquè no tots els exercicis tenen imatge pujada.
            // Aquí guardo el camí relatiu del fitxer (ex: "exercicis/abc.jpg").
            $table->string('imatge')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercicis');
    }
};
