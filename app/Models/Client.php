<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Client extends Model
{
    // Camps que es poden assignar massivament al fer create() o update().
    protected $fillable = ['user_id', 'dni', 'data_naixement', 'telefon'];

    /**
     * Relació 1:1 amb User.
     * Cada client té un únic usuari associat (les seves credencials de Breeze).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relació 1:N amb Rutina.
     * Un client pot tenir moltes rutines, però cada rutina pertany només a un client.
     * Així des d'un client puc accedir a totes les seves rutines amb $client->rutinas.
     */
    public function rutinas()
    {
        return $this->hasMany(Rutina::class);
    }
}
