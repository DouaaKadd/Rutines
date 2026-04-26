<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Rutina extends Model
{
    // Camps que es poden assignar massivament al fer create() o update().
    protected $fillable = ['client_id', 'nom', 'resum', 'duracio'];

    /**
     * Relació N:1 amb Client.
     * Cada rutina pertany a un únic client (el seu propietari).
     * Aquesta relació la faig servir al controlador per comprovar que la rutina
     * pertany al client autenticat abans de mostrar-la o modificar-la.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Relació M:N amb Exercici (a través de la taula pivot exercici_rutina).
     *
     * Una rutina pot tenir molts exercicis
     * i un mateix exercici pot estar a moltes rutines diferents, cadascuna amb les
     * seves pròpies sèries i repeticions.
     *
     * withPivot em deixa accedir als atributs extres del pivot des de la vista
     * amb $exercici->pivot->series i $exercici->pivot->repeticions.
     *
     * Aquesta relació la faig servir amb attach() per afegir un exercici a la rutina
     * (la "reserva") i amb detach() per treure'l.
     */
    public function exercicis()
    {
        return $this->belongsToMany(Exercici::class, 'exercici_rutina')
                     ->withPivot('series', 'repeticions')
                     ->withTimestamps();
    }
}
