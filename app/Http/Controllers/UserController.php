<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Practice;
use App\Models\Student;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->get('role');
        $query = User::query();

        if (in_array($role, ['coordinador', 'estudiante', 'tutor'], true)) {
            $query->where('role', $role);
        }

        if (! auth()->user()->isSystemAdmin()) {
            $query->where('role', '!=', 'admin');
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('users.index', compact('users', 'role'));
    }

    public function create()
    {
        $roles = $this->allowedRoles();

        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $role = $request->get('role');
        $allowedRoles = $this->allowedRoles();

        if (! in_array($role, $allowedRoles, true)) {
            abort(403, 'No tienes permiso para crear este tipo de usuario.');
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'min:8'],
            'role' => ['required', 'in:' . implode(',', $allowedRoles)],
        ];

        if ($role === 'estudiante') {
            $rules += [
                'student_code' => ['nullable', 'string', 'max:30', 'unique:students,student_code'],
                'document_number' => ['required', 'string', 'max:30', 'unique:students,document_number'],
                'career' => ['nullable', 'string', 'max:150'],
                'period' => ['nullable', 'string', 'max:50'],
                'parallel' => ['nullable', 'string', 'max:10'],
                'cycle' => ['nullable', 'string', 'max:20'],
                'phone' => ['nullable', 'string', 'max:30'],
                'address' => ['nullable', 'string', 'max:255'],
            ];
        }

        if ($role === 'tutor') {
            $rules += [
                'document_number' => ['required', 'string', 'max:30', 'unique:tutors,document_number'],
                'career' => ['nullable', 'string', 'max:150'],
                'phone' => ['nullable', 'string', 'max:30'],
                'position' => ['nullable', 'string', 'max:150'],
                'can_tutor' => ['nullable', 'boolean'],
            ];
        }

        if ($role === 'coordinador') {
            $rules += [
                'document_number' => ['required', 'string', 'max:30', 'unique:tutors,document_number'],
                'career' => ['nullable', 'string', 'max:150'],
                'phone' => ['nullable', 'string', 'max:30'],
                'can_tutor' => ['nullable', 'boolean'],
            ];
        }

        $data = $request->validate($rules, [
            'email.unique' => 'Ya existe un usuario con este correo.',
            'document_number.unique' => 'Ya existe una persona registrada con esta cédula.',
        ]);

        if ($data['role'] === 'coordinador') {
            if ($redirect = $this->blockCoordinatorChange()) {
                return $redirect;
            }
        }

        DB::transaction(function () use ($data, $request) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
            ]);

            if ($data['role'] === 'estudiante') {
                Student::create([
                    'user_id' => $user->id,
                    'student_code' => $data['student_code'] ?: Student::generateCode(),
                    'document_type' => 'Cédula',
                    'document_number' => $data['document_number'],
                    'career' => $data['career'] ?? null,
                    'period' => $data['period'] ?? null,
                    'parallel' => $data['parallel'] ?? null,
                    'cycle' => $data['cycle'] ?? null,
                    'phone' => $data['phone'] ?? null,
                    'address' => $data['address'] ?? null,
                ]);
            }

            if ($data['role'] === 'tutor') {
                Tutor::create([
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'document_number' => $data['document_number'],
                    'phone' => $data['phone'] ?? null,
                    'position' => $data['position'] ?? null,
                    'tutor_type' => 'academico',
                    'email' => $user->email,
                    'career' => $data['career'] ?? null,
                    'can_tutor' => true,
                ]);
            }

            if ($data['role'] === 'coordinador' && $request->boolean('can_tutor')) {
                Tutor::create([
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'document_number' => $data['document_number'],
                    'position' => 'Coordinador de Prácticas',
                    'tutor_type' => 'academico',
                    'email' => $user->email,
                    'career' => $data['career'] ?? null,
                    'can_tutor' => true,
                ]);
            }
        });

        return redirect()->route('users.index')->with('status', 'Usuario creado correctamente.');
    }

    public function toggle(User $user)
    {
        if (in_array($user->role, ['admin', 'coordinador'], true) && ! auth()->user()->isSystemAdmin()) {
            abort(403, 'Solo el administrador del sistema puede modificar coordinadores.');
        }

        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'No puedes desactivar tu propio usuario.']);
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['error' => 'No se puede desactivar al único administrador del sistema.']);
        }

        if ($user->role === 'coordinador'
            && $user->is_active
            && User::where('role', 'coordinador')->where('is_active', true)->count() <= 1) {
            return back()->withErrors(['error' => 'No se puede desactivar al único coordinador activo.']);
        }

        if ($user->role === 'coordinador') {
            if ($redirect = $this->blockCoordinatorChange()) {
                return $redirect;
            }
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('status', $user->is_active ? 'Usuario activado.' : 'Usuario desactivado.');
    }

    public function destroy(User $user)
    {
        if (in_array($user->role, ['admin', 'coordinador'], true) && ! auth()->user()->isSystemAdmin()) {
            abort(403, 'Solo el administrador del sistema puede eliminar coordinadores.');
        }

        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'No puedes eliminar tu propio usuario.']);
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['error' => 'No se puede eliminar al único administrador del sistema.']);
        }

        if ($user->role === 'coordinador') {
            if (User::where('role', 'coordinador')->count() <= 1) {
                return back()->withErrors(['error' => 'No se puede eliminar al único coordinador.']);
            }

            if (Certificate::where('issued_by', $user->id)->exists()) {
                return back()->withErrors(['error' => 'Este coordinador tiene certificados emitidos. Desactívalo en lugar de eliminarlo para conservar el historial.']);
            }

            if ($redirect = $this->blockCoordinatorChange()) {
                return $redirect;
            }
        }

        $user->delete();

        return redirect()->route('users.index')->with('status', 'Usuario eliminado.');
    }

    private function allowedRoles(): array
    {
        return auth()->user()->isSystemAdmin()
            ? ['estudiante', 'tutor', 'coordinador']
            : ['tutor'];
    }

    private function blockCoordinatorChange()
    {
        if (! Practice::whereIn('status', Practice::ACTIVE_STATUSES)->exists()) {
            return null;
        }

        return back()->withErrors([
            'error' => 'No se puede cambiar de coordinador mientras existan prácticas activas (postulada, aprobada o en curso). Espera a que terminen.',
        ]);
    }
}
