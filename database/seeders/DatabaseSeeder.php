<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Seeder principal de l'aplicació.
 *
 * Aquest és el seeder que crida la resta. L'ordre és important perquè
 * hi ha dependències: primer creo l'admin (un User), després les categories
 * i finalment els exercicis (que necessiten que les categories ja existeixin
 * per assignar la categoria_id).
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        /* Crido els seeders en l'ordre correcte. */
        $this->call([
            AdminSeeder::class,
            CategoriaSeeder::class,
            ExerciciSeeder::class,
        ]);
    }
}
