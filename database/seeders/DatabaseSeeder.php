<?php

namespace Database\Seeders;

use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $doctor = User::create([
            'name' => 'Dra. Laura Martínez',
            'email' => 'medico@salud.test',
            'password' => 'password',
            'role' => User::ROLE_DOCTOR,
            'dni' => '11111111A',
            'phone' => '600111222',
            'birth_date' => '1980-04-12',
            'weight' => 62.5,
            'height' => 168,
            'allergies' => null,
        ]);

        $patientOne = User::create([
            'name' => 'Juan Pérez',
            'email' => 'paciente1@salud.test',
            'password' => 'password',
            'role' => User::ROLE_PATIENT,
            'dni' => '22222222B',
            'phone' => '600333444',
            'birth_date' => '1992-09-03',
            'weight' => 80.2,
            'height' => 178,
            'allergies' => 'Penicilina',
        ]);

        $patientTwo = User::create([
            'name' => 'Ana Gómez',
            'email' => 'paciente2@salud.test',
            'password' => 'password',
            'role' => User::ROLE_PATIENT,
            'dni' => '33333333C',
            'phone' => '600555666',
            'birth_date' => '1975-01-22',
            'weight' => 58.0,
            'height' => 160,
            'allergies' => 'Polen, frutos secos',
        ]);

        $records = [
            [$patientOne, '2026-03-10', 'Faringitis aguda', 'Ibuprofeno 600mg cada 8h durante 5 días', 'Reposo y abundante hidratación'],
            [$patientOne, '2026-09-21', 'Esguince de tobillo grado I', 'Vendaje compresivo y hielo', 'Revisión en 2 semanas'],
            [$patientTwo, '2026-05-02', 'Hipertensión arterial leve', 'Enalapril 10mg/día', 'Control de tensión mensual'],
            [$patientTwo, '2026-10-15', 'Rinitis alérgica', 'Cetirizina 10mg/día', 'Evitar exposición al polen'],
        ];

        foreach ($records as [$patient, $date, $diagnosis, $treatment, $notes]) {
            MedicalRecord::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'date' => $date,
                'diagnosis' => $diagnosis,
                'treatment' => $treatment,
                'notes' => $notes,
            ]);
        }
    }
}
