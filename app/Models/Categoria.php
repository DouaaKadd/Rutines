<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    // Camps que es poden assignar massivament al fer create() o update().
    protected $fillable = ['nom', 'descripcio'];

    /**
     * Relació 1:N amb Exercici.
     * Una categoria pot contenir molts exercicis, però cada exercici pertany
     * només a una categoria. Així puc fer $categoria->exercicis per obtenir tots
     * els exercicis d'aquella categoria.
     */
    public function exercicis()
    {
        return $this->hasMany(Exercici::class);
    }
}
