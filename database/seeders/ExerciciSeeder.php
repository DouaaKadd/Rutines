<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Exercici;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Seeder dels exercicis del gimnàs.
 *
 * Carrego 25 exercicis (5 per cada categoria). Per cada exercici intento
 * trobar una imatge associada al directori database/seeders/exercici_images
 * i la copio a public/storage/exercicis amb Storage::put. Així quan faig
 * php artisan migrate:fresh --seed ja queda tot el catàleg muntat amb
 * imatges incloses.
 */
class ExerciciSeeder extends Seeder
{
    public function run(): void
    {
        /* Estructuro els exercicis en un array agrupat per categoria. Així al
         foreach puc buscar la categoria un sol cop i crear tots els seus
         exercicis de cop. */
        $exercicis = [
            // Braços
            'Braços' => [
                ['nom' => 'Curl de bíceps amb mancuernes', 'descripcio' => 'Agafa una mancuerna a cada mà i fes flexió del colze portant el pes cap a l\'espatlla. Treballa el bíceps.'],
                ['nom' => 'Extensió de tríceps amb corda', 'descripcio' => 'A la politja alta, agafa la corda i estira els braços cap avall. Treballa el tríceps.'],
                ['nom' => 'Press militar amb barra', 'descripcio' => 'Amb la barra a l\'alçada de les espatlles, empeny cap amunt fins a estendre els braços. Treballa espatlles i tríceps.'],
                ['nom' => 'Elevacions laterals', 'descripcio' => 'Amb mancuernes als costats, eleva els braços lateralment fins a l\'alçada de les espatlles. Treballa el deltoide lateral.'],
                ['nom' => 'Curl martell', 'descripcio' => 'Amb les mans en posició neutra, flexiona els colzes portant les mancuernes cap amunt. Treballa bíceps i avantbraç.'],
            ],
            // Cames
            'Cames' => [
                ['nom' => 'Sentadilla amb barra', 'descripcio' => 'Amb la barra a l\'esquena, flexiona genolls i malucs fins que les cuixes estiguin paral·leles al terra. Treballa quàdriceps i glutis.'],
                ['nom' => 'Premsa de cames', 'descripcio' => 'A la màquina de premsa, empeny la plataforma amb els peus fins a estendre les cames. Treballa quàdriceps i glutis.'],
                ['nom' => 'Pes mort romanès', 'descripcio' => 'Amb la barra, inclina el tronc endavant mantenint les cames quasi rectes. Treballa isquiotibials i glutis.'],
                ['nom' => 'Extensió de quàdriceps', 'descripcio' => 'A la màquina d\'extensió, estira les cames fins a quedar rectes. Aïlla els quàdriceps.'],
                ['nom' => 'Curl femoral', 'descripcio' => 'A la màquina de curl, flexiona les cames portant els talons cap als glutis. Treballa els isquiotibials.'],
            ],
            // Pit
            'Pit' => [
                ['nom' => 'Press de banca pla', 'descripcio' => 'Estirat al banc, baixa la barra fins al pit i empeny cap amunt. Exercici principal de pit.'],
                ['nom' => 'Press de banca inclinat', 'descripcio' => 'Igual que el press pla però amb el banc inclinat a 30-45°. Treballa la part superior del pit.'],
                ['nom' => 'Obertures amb mancuernes', 'descripcio' => 'Estirat al banc, obre els braços amb mancuernes en arc lateral i torna a tancar. Estira i treballa el pit.'],
                ['nom' => 'Fons a les paral·leles', 'descripcio' => 'Agafat a les barres paral·leles, baixa el cos flexionant colzes i torna a pujar. Treballa pit i tríceps.'],
                ['nom' => 'Creuament de cables', 'descripcio' => 'A la màquina de politges, porta les mans des dels costats fins al centre del cos. Treballa el pit.'],
            ],
            // Esquena
            'Esquena' => [
                ['nom' => 'Dominades', 'descripcio' => 'Penja de la barra i puja el cos fins que la barbeta passi la barra. Treballa dorsal i bíceps.'],
                ['nom' => 'Rem amb barra', 'descripcio' => 'Inclinat endavant, tira la barra cap a l\'abdomen. Treballa el dorsal i la part mitja de l\'esquena.'],
                ['nom' => 'Rem amb mancuerna', 'descripcio' => 'Amb un genoll al banc, tira la mancuerna cap al maluc. Treballa el dorsal unilateralment.'],
                ['nom' => 'Jalón al pit', 'descripcio' => 'A la màquina de politja alta, tira la barra cap al pit. Treballa el dorsal ample.'],
                ['nom' => 'Rem a la politja baixa', 'descripcio' => 'Assegut, tira l\'agafador cap a l\'abdomen mantenint l\'esquena recta. Treballa l\'esquena mitja.'],
            ],
            // Core
            'Core' => [
                ['nom' => 'Planxa abdominal', 'descripcio' => 'Mantingues el cos recte recolzat sobre avantbraços i puntes dels peus. Treballa tot el core.'],
                ['nom' => 'Crunch abdominal', 'descripcio' => 'Estirat a terra, eleva les espatlles cap als genolls contraient l\'abdomen. Treballa el recte abdominal.'],
                ['nom' => 'Elevació de cames', 'descripcio' => 'Penjat a la barra, eleva les cames fins a 90°. Treballa l\'abdomen inferior.'],
                ['nom' => 'Russian twist', 'descripcio' => 'Assegut amb el tronc inclinat, gira el tors d\'un costat a l\'altre amb un pes. Treballa els oblics.'],
                ['nom' => 'Roda abdominal', 'descripcio' => 'De genolls, fes rodar la roda endavant estirant el cos i torna. Treballa tot el core amb intensitat.'],
            ],
        ];

        /* Per cada grup busco la categoria a la BD (que ha creat el CategoriaSeeder
         abans) i creo els seus exercicis assignant la categoria_id correcta.
         També crido buscarImatge() per intentar associar una imatge si n'hi ha. */
        foreach ($exercicis as $categoriaNom => $llistaExercicis) {
            $categoria = Categoria::where('nom', $categoriaNom)->first();
            foreach ($llistaExercicis as $exercici) {
                Exercici::create([
                    'categoria_id' => $categoria->id,
                    'nom' => $exercici['nom'],
                    'descripcio' => $exercici['descripcio'],
                    'imatge' => $this->buscarImatge($exercici['nom']),
                ]);
            }
        }
    }

    /*
      Busca una imatge font a database/seeders/exercici_images amb el nom
      convertit a slug (per exemple 'Curl de bíceps' -> 'curl-de-biceps').
      Si la troba, la copia a public/storage/exercicis i retorna la ruta.
     Si no en troba cap, retorna null perquè el camp imatge és nullable.
     */
    private function buscarImatge(string $nom): ?string
    {
        /* Faig servir Str::slug() per convertir el nom a un format de fitxer
         segur (sense accents, espais ni majúscules). Així el nom de la imatge
         coincideix amb el nom de l'exercici. */
        $slug = Str::slug($nom);
        $font = database_path('seeders/exercici_images');

        /* Provo diverses extensions perquè les imatges les vaig pujar jo a mà
         i no totes són del mateix format. Si trobo una coincidència, la copio
         amb Storage::put() (que usa el disc public configurat al .env) i
         retorno el camí relatiu per guardar-lo a la BD. */
        foreach (['jpg', 'jpeg', 'png', 'webp', 'gif'] as $ext) {
            $path = "{$font}/{$slug}.{$ext}";
            if (file_exists($path)) {
                $desti = "exercicis/{$slug}.{$ext}";
                Storage::put($desti, file_get_contents($path));
                return $desti;
            }
        }

        return null;
    }
}
