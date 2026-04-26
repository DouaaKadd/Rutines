<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CategoriaController as AdminCategoriaController;
use App\Http\Controllers\Admin\ExerciciController as AdminExerciciController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExerciciController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RutinaController;
use Illuminate\Support\Facades\Route;

/*
Fitxer de rutes web del projecte.
 Tinc tres blocs ben diferenciats:
   1. La pàgina de benvinguda (pública, sense auth).
   2. Les rutes del client, protegides pel middleware 'auth' de Breeze.
   3. Les rutes d'admin, protegides per 'auth' + el meu middleware 'admin'.
*/

// Pàgina benvinguda. 
Route::get('/', function () {
    return view('welcome');
});

/*
| Grup de rutes del client. Tot el que hi ha aquí dins requereix estar loguejat
| (middleware 'auth'). Si un usuari no autenticat hi prova d'entrar, Breeze
| el redirigeix automàticament al login.
*/
Route::middleware('auth')->group(function () {

    // Dashboard del client 
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Catàleg d'exercicis. 
    Route::get('/exercicis', [ExerciciController::class, 'index'])->name('exercicis.index');

    // CRUD de rutines. 
    Route::resource('rutines', RutinaController::class)->parameters(['rutines' => 'rutina']);

    /* Aquestes dues rutes són les que materialitzen la relació M:N entre
       rutines i exercicis a través de la taula pivot exercici_rutina:
       - afegirExercici fa attach() (crea una fila a la pivot amb series/repeticions).
       - treureExercici fa detach() (elimina la fila de la pivot). */
    Route::post('/rutines/{rutina}/exercicis', [RutinaController::class, 'afegirExercici'])->name('rutines.afegirExercici');
    Route::delete('/rutines/{rutina}/exercicis/{exercici}', [RutinaController::class, 'treureExercici'])->name('rutines.treureExercici');

    // Perfil de l'usuari 
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
| Grup de rutes d'administració.
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard de l'admin. 
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // CRUD complet de categories. 
    Route::resource('categorias', AdminCategoriaController::class);

    // CRUD complet d'exercicis. 
    Route::resource('exercicis', AdminExerciciController::class);
});

require __DIR__.'/auth.php';
