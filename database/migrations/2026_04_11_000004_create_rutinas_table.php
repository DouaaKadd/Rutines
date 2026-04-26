<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migració de la taula rutinas.
 *
 * Cada rutina pertany a un client (relació N:1) i pot tenir molts exercicis (M:N).
 * Els exercicis es relacionen a través de la taula pivot exercici_rutina.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rutinas', function (Blueprint $table) {
            $table->id();

            // Clau forana cap a clients (relació N:1).
            // Si s'esborra el client, també s'esborren les seves rutines.
            $table->foreignId('client_id')->constrained()->onDelete('cascade');

            $table->string('nom');
            $table->text('resum')->nullable(); // El resum és opcional.
            $table->integer('duracio'); // Duració en minuts.

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rutinas');
    }
};
