<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificaPerfil
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$perfis): Response
    {
        $perfil = $request->user()->role;

        if (!in_array($perfil, $perfis)) {
            abort(403, 'Acesso negado.');
        } else {
            return $next($request);
        }
    }
}
