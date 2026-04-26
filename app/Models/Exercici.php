<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Exercici extends Model
{
    // Camps que es poden assignar massivament al fer create() o update().
    // El camp imatge és opcional (es desa amb Storage al pujar-la des del formulari).
    protected $fillable = ['categoria_id', 'nom', 'descripcio', 'imatge'];

    /**
     * Relació N:1 amb Categoria.
     * Cada exercici pertany a una sola categoria.
     * Així puc fer $exercici->categoria->nom per saber a quin grup muscular pertany.
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * Relació M:N amb Rutina (a través de la taula pivot exercici_rutina).
     *
     * Un mateix exercici pot estar a moltes rutines diferents, i cada rutina
     * pot tenir molts exercicis. La taula pivot guarda dades extres per cada combinació:
     * sèries i repeticions concretes per aquell exercici dins d'aquella rutina.
     *
     * withPivot em permet accedir a aquests atributs extres amb $exercici->pivot->series.
     * withTimestamps fa que es guardin automàticament created_at i updated_at a la pivot.
     */
    public function rutinas()
    {
        return $this->belongsToMany(Rutina::class, 'exercici_rutina')
                     ->withPivot('series', 'repeticions')
                     ->withTimestamps();
    }
}
