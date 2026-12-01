<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class PatientController extends Controller
{
    public function profile(Request $request): JsonResponse
    {
        try {
            $user = $request->user()->load('medicalRecords.doctor:id,name,email');

            return ApiResponse::success('Datos médicos obtenidos correctamente', $user);
        } catch (Throwable $exception) {
            report($exception);

            return ApiResponse::error('Error al obtener los datos médicos', null, 500);
        }
    }

    public function history(Request $request): JsonResponse
    {
        try {
            $records = $request->user()->medicalRecords()->with('doctor:id,name,email')->get();

            return ApiResponse::success('Historial médico obtenido correctamente', $records);
        } catch (Throwable $exception) {
            report($exception);

            return ApiResponse::error('Error al obtener el historial médico', null, 500);
        }
    }

    public function updateBiometrics(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'weight' => ['required_without:height', 'numeric', 'min:1', 'max:500'],
                'height' => ['required_without:weight', 'numeric', 'min:30', 'max:260'],
            ]);

            $user = $request->user();
            $user->update($validated);

            return ApiResponse::success('Datos biométricos actualizados correctamente', $user->only(['id', 'name', 'weight', 'height']));
        } catch (ValidationException $exception) {
            return ApiResponse::error('Datos no válidos', $exception->errors(), 422);
        } catch (Throwable $exception) {
            report($exception);

            return ApiResponse::error('Error al actualizar los datos biométricos', null, 500);
        }
    }
}
