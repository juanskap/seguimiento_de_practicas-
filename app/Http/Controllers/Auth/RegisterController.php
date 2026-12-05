<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Registro público de estudiantes (/registro).
 * Crea la cuenta y asigna automáticamente el código de estudiante.
 */
class RegisterController extends Controller
{
    // Muestra el formulario con una vista previa del próximo código.
    public function showRegistrationForm()
    {
        return view('auth.register', [
            'studentCodePreview' => Student::generateCode(),
        ]);
    }

    // Valida los datos, crea usuario + estudiante y deja la sesión iniciada.
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
            'document_type' => ['required', 'in:Cédula'],
            'document_number' => ['required', 'string', 'max:30', 'unique:students,document_number'],
            'career' => ['nullable', 'string', 'max:150'],
            'period' => ['nullable', 'string', 'max:50'],
            'parallel' => ['nullable', 'string', 'max:10'],
            'cycle' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
        ], [
            'email.unique' => 'Ya existe una cuenta con este correo. Inicia sesión o usa otro correo.',
            'document_number.unique' => 'Ya existe una cuenta con esta cédula. Cada estudiante solo puede tener una cuenta.',
        ]);

        // Se guardan usuario y estudiante en una sola transacción.
        $student = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'estudiante',
            ]);

            return Student::create([
                'user_id' => $user->id,
                'student_code' => Student::generateCode(),
                'document_type' => $data['document_type'],
                'document_number' => $data['document_number'],
                'career' => $data['career'] ?? null,
                'period' => $data['period'] ?? null,
                'parallel' => $data['parallel'] ?? null,
                'cycle' => $data['cycle'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
            ]);
        });

        Auth::login($student->user);

        return redirect()->route('dashboard')
            ->with('status', 'Tu cuenta fue creada. Tu código de estudiante es ' . $student->student_code . '.');
    }
}
