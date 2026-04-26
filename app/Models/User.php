<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Camps que es poden assignar massivament amb create() o update().
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // Camps amagats quan el model es converteix a JSON (per seguretat).
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Conversions automàtiques de tipus.
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // La contrasenya es guarda automàticament encriptada.
        ];
    }

    /**
     * Relació 1:1 amb Client.
     * Cada usuari té un únic perfil de client associat amb les seves dades personals.
     */
    public function client()
    {
        return $this->hasOne(Client::class);
    }
}
