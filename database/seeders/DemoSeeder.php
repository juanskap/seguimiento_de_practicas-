<?php

namespace Database\Seeders;

use App\Models\Advance;
use App\Models\Certificate;
use App\Models\Company;
use App\Models\Practice;
use App\Models\Student;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@instituto.edu'],
            ['name' => 'Administrador', 'password' => Hash::make('admin12345'), 'role' => 'admin']
        );

        $company = Company::firstOrCreate(
            ['ruc' => '20123456789'],
            ['name' => 'Empresa Demo S.A.C.', 'email' => 'contacto@empresademo.com', 'is_active' => true]
        );

        $tutor = Tutor::firstOrCreate(
            ['company_id' => $company->id, 'tutor_type' => 'empresarial'],
            [
                'user_id' => null,
                'name' => 'Tutor Demo',
                'position' => 'Jefe de proyectos',
                'email' => 'contacto@empresademo.com',
                'can_tutor' => false,
            ]
        );

        $academicUser = User::firstOrCreate(
            ['email' => 'tutor.academico@instituto.edu'],
            ['name' => 'Tutor Academico Demo', 'password' => Hash::make('tutoracademico12345'), 'role' => 'tutor']
        );
        $academicTutor = Tutor::firstOrCreate(
            ['user_id' => $academicUser->id],
            [
                'name' => $academicUser->name,
                'document_number' => '09090909',
                'tutor_type' => 'academico',
                'email' => $academicUser->email,
                'position' => 'Docente supervisor de practicas',
                'can_tutor' => true,
            ]
        );

        $studentUser = User::firstOrCreate(
            ['email' => 'estudiante@instituto.edu'],
            ['name' => 'Estudiante Demo', 'password' => Hash::make('estudiante12345'), 'role' => 'estudiante']
        );
        $student = Student::firstOrCreate(
            ['user_id' => $studentUser->id],
            [
                'student_code' => 'EST-001',
                'document_type' => 'Cédula',
                'document_number' => '12345678',
            ]
        );

        $practice = Practice::firstOrCreate(
            ['code' => 'PRAC-DEMO-001'],
            [
                'student_id' => $student->id,
                'company_id' => $company->id,
                'tutor_id' => $tutor->id,
                'academic_tutor_id' => $academicTutor->id,
                'position' => 'Desarrollo de software',
                'start_date' => now()->subDays(60),
                'end_date' => now()->addDays(20),
                'status' => 'en_curso',
                'approved_at' => now()->subDays(61),
            ]
        );

        // Práctica de demostración para ver el informe desde el paso 1.
        Practice::firstOrCreate(
            ['code' => 'PRAC-DEMO-002'],
            [
                'student_id' => $student->id,
                'company_id' => $company->id,
                'tutor_id' => $tutor->id,
                'academic_tutor_id' => $academicTutor->id,
                'position' => 'Desarrollo de software',
                'start_date' => now(),
                'end_date' => now()->addDays(60),
                'status' => 'en_curso',
                'approved_at' => now(),
            ]
        );

        $first = $practice->stages()->where('stage', 'primera')->first();
        $second = $practice->stages()->where('stage', 'segunda')->first();

        $first->update([
            'start_date' => $practice->start_date,
            'end_date' => $practice->start_date->copy()->addDays(24),
            'status' => 'completada',
        ]);
        $second->update([
            'start_date' => $practice->start_date->copy()->addDays(24),
            'end_date' => $practice->end_date,
            'status' => 'en_curso',
        ]);

        Advance::firstOrCreate(
            ['practice_stage_id' => $first->id, 'date' => now()->subDays(50), 'hours' => 96],
            [
                'user_id' => $studentUser->id,
                'activity' => 'Desarrollo del módulo de prácticas',
                'status' => 'aprobado',
                'approved_by' => $admin->id,
                'approved_at' => now()->subDays(49),
            ]
        );

        Advance::firstOrCreate(
            ['practice_stage_id' => $second->id, 'date' => now()->subDays(5), 'hours' => 40],
            [
                'user_id' => $studentUser->id,
                'activity' => 'Pruebas y documentación del sistema',
                'status' => 'aprobado',
                'approved_by' => $admin->id,
                'approved_at' => now()->subDays(4),
            ]
        );

        $this->command->info('Datos demo creados: admin, estudiante, tutor académico, supervisor empresarial, empresa, práctica y avances.');
    }
}
