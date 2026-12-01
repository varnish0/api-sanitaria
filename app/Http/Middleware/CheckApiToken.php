<?php

namespace App\Http\Middleware;

use App\Http\Responses\ApiResponse;
use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class CheckApiToken
{
    /**
     * Acepta el token en la cabecera "Authorization: Bearer <token>",
     * en la cabecera "X-API-TOKEN" o en el parámetro "token".
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $plainToken = $request->bearerToken()
                ?? $request->header('X-API-TOKEN')
                ?? $request->query('token')
                ?? $request->input('token');

            if (! $plainToken) {
                return ApiResponse::error('Token no proporcionado', null, 401);
            }

            $apiToken = ApiToken::with('user')
                ->where('token', hash('sha256', $plainToken))
                ->first();

            if (! $apiToken || ! $apiToken->user) {
                return ApiResponse::error('Token inválido', null, 401);
            }

            if ($apiToken->isExpired()) {
                return ApiResponse::error('Token expirado', null, 401);
            }

            $apiToken->forceFill(['last_used_at' => now()])->save();

            $request->attributes->set('api_token', $apiToken);
            $request->setUserResolver(fn () => $apiToken->user);
        } catch (Throwable $exception) {
            report($exception);

            return ApiResponse::error('Error al validar el token', null, 500);
        }

        return $next($request);
    }
}
