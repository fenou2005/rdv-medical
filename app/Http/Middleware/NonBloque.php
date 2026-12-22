<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class NonBloque
{
    public function handle(Request $request, Closure $next)
    {
        abort_if((bool) $request->user()->bloque, 403, 'Votre compte est bloqué.');
        return $next($request);
    }
}
