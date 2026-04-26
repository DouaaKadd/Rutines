<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

/**
 * Seeder de les categories d'exercicis.
 *
 * Creo les 5 categories fixes que faig servir per organitzar el catàleg
 * d'exercicis del gimnàs. Aquestes categories són les que apareixen al
 * filtre de la vista de llistat d'exercicis i les que utilitza l'admin
 * per classificar cada exercici nou.
 */
class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        /* Defineixo les categories en un array per crear-les totes amb un sol
         foreach. Si en el futur vull afegir-ne una de nova (per exemple
         'Cardio'), només he d'afegir-la aquí. */
        $categories = [
            ['nom' => 'Braços', 'descripcio' => 'Exercicis per treballar músculs dels braços i espatlla.'],
            ['nom' => 'Cames', 'descripcio' => 'Exercicis per treballar tota la musculatura de tren inferior.'],
            ['nom' => 'Pit', 'descripcio' => 'Exercicis per treballar el pit.'],
            ['nom' => 'Esquena', 'descripcio' => 'Exercicis per treballar tota l\'esquena.'],
            ['nom' => 'Core', 'descripcio' => 'Exercicis per treballar abdomen i zona lumbar.'],
        ];

        foreach ($categories as $categoria) {
            Categoria::create($categoria);
        }
    }
}
