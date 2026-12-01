<?php

namespace App\Http\Middleware;

use App\Http\Responses\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Uso: ->middleware('role:medico')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return ApiResponse::error('No autenticado', null, 401);
        }

        if (! in_array($user->role, $roles, true)) {
            return ApiResponse::error('Acceso denegado: se requiere rol '.implode(' o ', $roles), null, 403);
        }

        return $next($request);
    }
}
