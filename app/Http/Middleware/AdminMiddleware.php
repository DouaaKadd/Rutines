<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Middleware personalitzat per protegir les rutes d'administració.
 *
 * Només deixa entrar a /admin/* l'usuari amb email admin@admin.cat.
 * La resta d'usuaris són redirigits al dashboard del client.
 * Així mantinc separada la part d'admin de la part de client sense
 * haver de fer comprovacions a cada controlador.
 */
class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        /* Si la ruta no comença per admin/, no cal fer cap comprovació
         i deixo passar la petició directament. Així el middleware només
         actua quan toca */
        if (!$request->is('admin/*')) {
            return $next($request);
        }

        /* Comprovo dues coses alhora: que l'usuari estigui autenticat
         i que el seu email sigui el de l'admin. Si compleix totes dues,
         el deixo continuar cap a la zona d'administració. */
        if (Auth::check() && Auth::user()->email === 'admin@admin.cat') {
            return $next($request);
        }

        /* Si arriba aquí és que no és l'admin (o no està loguejat),
         per tant el redirigeixo al dashboard del client. */
        return redirect()->route('dashboard');
    }
}
