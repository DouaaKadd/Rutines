<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migració de la taula clients.
 *
 * Aquesta taula guarda les dades de perfil del client (DNI, data naixement, telèfon)
 * i està relacionada 1:1 amb la taula users de Breeze a través de user_id.
 * Així mantinc separades les dades d'autenticació de les dades personals.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();

            // Clau forana cap a users (relació 1:1).
            // onDelete cascade fa que si s'esborra l'usuari, també s'esborri el client.
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // El DNI ha de ser únic perquè no hi pot haver dos clients amb el mateix.
            $table->string('dni')->unique();

            $table->date('data_naixement');
            $table->string('telefon');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Si reverteixo la migració, esborro la taula sencera.
        Schema::dropIfExists('clients');
    }
};
