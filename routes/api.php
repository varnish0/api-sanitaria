<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\PatientController;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rutas privadas (requieren token)
Route::middleware('api.token')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Paciente: sus propios datos
    Route::get('/me', [PatientController::class, 'profile']);
    Route::get('/me/history', [PatientController::class, 'history']);
    Route::patch('/me/biometrics', [PatientController::class, 'updateBiometrics']);

    // Médico: gestión de pacientes
    Route::middleware('role:medico')->prefix('patients')->group(function () {
        Route::get('/', [DoctorController::class, 'patients']);
        Route::get('/{id}', [DoctorController::class, 'showPatient'])->whereNumber('id');
        Route::post('/{id}/records', [DoctorController::class, 'storeRecord'])->whereNumber('id');
        Route::patch('/{id}/allergies', [DoctorController::class, 'updateAllergies'])->whereNumber('id');
    });
});
