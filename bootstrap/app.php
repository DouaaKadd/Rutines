<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        /* Registro el meu middleware d'admin amb un àlies curt ('admin').
         Així al fitxer de rutes el puc aplicar amb middleware('admin') en
         comptes d'haver d'escriure tot el namespace de la classe.
         No el poso com a global perquè abans em donava problemes amb la sessió
         (s'executava abans que la sessió estigués carregada i Auth::check()
         retornava false), així que el faig servir només a les rutes d'admin. */
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
