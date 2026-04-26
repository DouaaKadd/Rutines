<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migració de la taula intermèdia (pivot) exercici_rutina.
 *
 * Aquesta taula implementa la relació M:N entre
 * rutines i exercicis. A part de les dues claus foranes, també guarda
 * dos atributs propis (sèries i repeticions).
 * Així el mateix exercici pot estar a una rutina amb 3 sèries de 10
 * i a una altra rutina amb 4 sèries de 8.
 */

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercici_rutina', function (Blueprint $table) {
            $table->id();

            /* Les dues claus foranes que connecten amb les taules rutinas i exercicis.
             Si s'esborra una rutina o un exercici, també s'esborra la seva entrada
             a la taula pivot. */

            $table->foreignId('rutina_id')->constrained('rutinas')->onDelete('cascade');
            $table->foreignId('exercici_id')->constrained('exercicis')->onDelete('cascade');

            /* Atributs extres del pivot. Aquests són els que faig accessibles als models
             amb withPivot('series', 'repeticions') i que es poden passar al mètode attach(). */
            
            $table->integer('series');
            $table->integer('repeticions');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exercici_rutina');
    }
};
