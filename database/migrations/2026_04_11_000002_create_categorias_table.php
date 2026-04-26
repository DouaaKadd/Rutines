<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migració de la taula categorias.
 *
 * Aquesta taula guarda els grups musculars o tipus d'entrenament que faig servir
 * per organitzar el catàleg d'exercicis (Braços, Cames, Pit, Esquena, Core).
 * És una taula independent que no té cap clau forana cap a altres taules.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('descripcio'); // Faig servir text perquè la descripció pot ser llarga.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
