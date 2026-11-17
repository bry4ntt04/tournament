<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SoloRol
{
    /* 1.Deja pasar la petición solo si el usuario tiene el rol indicado.
    2.Parámetro: $rol ('admin' o 'cliente').
    3.Retorna: la siguiente petición o error 403 si el rol no coincide.
     */
    public function handle(Request $request, Closure $next, string $rol): Response
    {
        if (auth()->user()->role !== $rol) {
            abort(403, 'Acceso denegado.');
        }

        return $next($request);
    }
}