<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class DoctorController extends Controller
{
    public function patients(): JsonResponse
    {
        try {
            $patients = User::where('role', User::ROLE_PATIENT)->orderBy('name')->get();

            return ApiResponse::success('Listado de pacientes', $patients);
        } catch (Throwable $exception) {
            report($exception);

            return ApiResponse::error('Error al obtener los pacientes', null, 500);
        }
    }

    public function showPatient(int $id): JsonResponse
    {
        try {
            $patient = $this->findPatient($id)->load('medicalRecords.doctor:id,name,email');

            return ApiResponse::success('Ficha del paciente obtenida correctamente', $patient);
        } catch (ModelNotFoundException) {
            return ApiResponse::error('Paciente no encontrado', null, 404);
        } catch (Throwable $exception) {
            report($exception);

            return ApiResponse::error('Error al obtener la ficha del paciente', null, 500);
        }
    }

    public function storeRecord(Request $request, int $id): JsonResponse
    {
        try {
            $patient = $this->findPatient($id);

            $validated = $request->validate([
                'date' => ['sometimes', 'date', 'before_or_equal:today'],
                'diagnosis' => ['required', 'string', 'max:255'],
                'treatment' => ['nullable', 'string', 'max:2000'],
                'notes' => ['nullable', 'string', 'max:2000'],
            ]);

            $record = $patient->medicalRecords()->create($validated + [
                'date' => now()->toDateString(),
                'doctor_id' => $request->user()->id,
            ]);

            return ApiResponse::success('Entrada añadida al historial', $record->load('doctor:id,name,email'), 201);
        } catch (ModelNotFoundException) {
            return ApiResponse::error('Paciente no encontrado', null, 404);
        } catch (ValidationException $exception) {
            return ApiResponse::error('Datos no válidos', $exception->errors(), 422);
        } catch (Throwable $exception) {
            report($exception);

            return ApiResponse::error('Error al añadir la entrada al historial', null, 500);
        }
    }

    public function updateAllergies(Request $request, int $id): JsonResponse
    {
        try {
            $patient = $this->findPatient($id);

            $validated = $request->validate([
                'allergies' => ['present', 'nullable', 'string', 'max:1000'],
            ]);

            $patient->update($validated);

            return ApiResponse::success('Alergias actualizadas correctamente', $patient->only(['id', 'name', 'allergies']));
        } catch (ModelNotFoundException) {
            return ApiResponse::error('Paciente no encontrado', null, 404);
        } catch (ValidationException $exception) {
            return ApiResponse::error('Datos no válidos', $exception->errors(), 422);
        } catch (Throwable $exception) {
            report($exception);

            return ApiResponse::error('Error al actualizar las alergias', null, 500);
        }
    }

    private function findPatient(int $id): User
    {
        return User::where('role', User::ROLE_PATIENT)->findOrFail($id);
    }
}
