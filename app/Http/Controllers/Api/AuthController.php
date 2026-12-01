<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:6'],
                'dni' => ['nullable', 'string', 'max:20', 'unique:users,dni'],
                'phone' => ['nullable', 'string', 'max:20'],
                'birth_date' => ['nullable', 'date', 'before:today'],
                'weight' => ['nullable', 'numeric', 'min:1', 'max:500'],
                'height' => ['nullable', 'numeric', 'min:30', 'max:260'],
                'allergies' => ['nullable', 'string', 'max:1000'],
            ]);

            // El registro público siempre crea pacientes; los médicos se dan de alta por seeder/administración
            $user = User::create([...$validated, 'role' => User::ROLE_PATIENT]);

            return ApiResponse::success('Usuario registrado correctamente', $user->fresh(), 201);
        } catch (ValidationException $exception) {
            return ApiResponse::error('Datos no válidos', $exception->errors(), 422);
        } catch (Throwable $exception) {
            report($exception);

            return ApiResponse::error('Error al registrar el usuario', null, 500);
        }
    }

    public function login(Request $request): JsonResponse
    {
        try {
            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required', 'string'],
            ]);

            $user = User::where('email', $credentials['email'])->first();

            if (! $user || ! Hash::check($credentials['password'], $user->password)) {
                return ApiResponse::error('Credenciales incorrectas', null, 401);
            }

            $plainToken = Str::random(60);

            $user->apiTokens()->create([
                'token' => hash('sha256', $plainToken),
                'expires_at' => now()->addDay(),
            ]);

            return ApiResponse::success('Login correcto', [
                'token' => $plainToken,
                'token_type' => 'Bearer',
                'expires_at' => now()->addDay()->toIso8601String(),
                'user' => $user,
            ]);
        } catch (ValidationException $exception) {
            return ApiResponse::error('Datos no válidos', $exception->errors(), 422);
        } catch (Throwable $exception) {
            report($exception);

            return ApiResponse::error('Error al iniciar sesión', null, 500);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            $request->attributes->get('api_token')?->delete();

            return ApiResponse::success('Sesión cerrada: token revocado');
        } catch (Throwable $exception) {
            report($exception);

            return ApiResponse::error('Error al cerrar sesión', null, 500);
        }
    }
}
