<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder de l'usuari administrador.
 *
 * Creo un únic usuari amb l'email admin@admin.cat. Aquest email és el que
 * comprova l'AdminMiddleware per donar accés a la zona /admin/*.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        /* Faig servir Hash::make() per encriptar la contrasenya, mai la guardo
         en text pla.  */
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@admin.cat',
            'password' => Hash::make('admin1234'),
        ]);
    }
}
