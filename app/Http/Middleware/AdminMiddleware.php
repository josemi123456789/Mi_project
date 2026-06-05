<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Si no es admin, le bloqueamos el paso y le damos error 403
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Acceso denegado. Esta área es solo para el administrador agrícola.');
        }

        return $next($request);
    }
}