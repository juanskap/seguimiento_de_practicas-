@extends('layouts.app')
{{-- Alta de usuarios con datos según el rol seleccionado. --}}
@section('title', 'Nuevo usuario')
@section('content')
<div class="row justify-content-center">
<div class="col-md-9">
    <div class="card">
        <div class="card-header"><h5 class="mb-0">Nuevo usuario</h5></div>
        <div class="card-body">
            {{-- Formulario de creación. --}}
            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Apellidos y nombres</label><input type="text" class="form-control" name="name" value="{{ old('name') }}" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label" id="email-label">Correo de la cuenta</label><input type="email" class="form-control" name="email" value="{{ old('email') }}" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Contraseña</label><input type="password" class="form-control" name="password" required minlength="8"></div>
                    {{-- Selección del rol y campos comunes. --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Rol</label>
                        @php
                            $roles = $roles ?? ['estudiante', 'tutor', 'coordinador'];
                            $roleLabels = [
                                'estudiante' => 'Estudiante',
                                'tutor' => 'Tutor académico',
                                'coordinador' => 'Coordinador de Prácticas',
                            ];
                            $selectedRole = old('role', $roles[0]);
                        @endphp
                        <select class="form-select" name="role" id="role">
                            @foreach ($roles as $roleOption)
                                <option value="{{ $roleOption }}" {{ $selectedRole === $roleOption ? 'selected' : '' }}>{{ $roleLabels[$roleOption] ?? ucfirst($roleOption) }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">
                            @if (auth()->user()->isSystemAdmin())
                                El administrador puede crear coordinadores, tutores y estudiantes.
                            @else
                                Como coordinador solo puedes crear tutores académicos. Los estudiantes se registran por `/registro`.
                            @endif
                        </div>
                    </div>

                    {{-- Datos de la persona. --}}
                    <div class="col-12"><hr><h6 class="text-muted">Datos de la persona</h6></div>

                    <div class="col-md-6 mb-3 person-field"><label class="form-label">N° de cédula</label><input type="text" class="form-control" name="document_number" value="{{ old('document_number') }}"></div>
                    <div class="col-md-6 mb-3 person-field"><label class="form-label">Carrera</label><input type="text" class="form-control" name="career" value="{{ old('career') }}" placeholder="Ej. Desarrollo de Software"></div>
                    <div class="col-md-6 mb-3 person-field"><label class="form-label">Teléfono / celular</label><input type="text" class="form-control" name="phone" value="{{ old('phone') }}"></div>

                    {{-- Campos específicos del estudiante. --}}
                    <div class="col-md-6 mb-3 role-field" data-role="estudiante"><label class="form-label">Código de estudiante <span class="text-muted">(opcional; se genera automáticamente)</span></label><input type="text" class="form-control" name="student_code" value="{{ old('student_code') }}" placeholder="Ej. EST-2026-0002"></div>
                    <div class="col-md-3 mb-3 role-field" data-role="estudiante"><label class="form-label">Período</label><input type="text" class="form-control" name="period" value="{{ old('period') }}" placeholder="I PAO 2026"></div>
                    <div class="col-md-3 mb-3 role-field" data-role="estudiante"><label class="form-label">Paralelo</label><input type="text" class="form-control" name="parallel" value="{{ old('parallel') }}"></div>
                    <div class="col-md-3 mb-3 role-field" data-role="estudiante"><label class="form-label">Semestre</label><input type="text" class="form-control" name="cycle" value="{{ old('cycle') }}"></div>
                    <div class="col-md-6 mb-3 role-field" data-role="estudiante"><label class="form-label">Dirección</label><input type="text" class="form-control" name="address" value="{{ old('address') }}"></div>

                    {{-- Campos específicos del tutor. --}}
                    <div class="col-md-6 mb-3 role-field" data-role="tutor"><label class="form-label">Cargo del docente</label><input type="text" class="form-control" name="position" value="{{ old('position') }}" placeholder="Ej. Docente supervisor de prácticas"></div>

                    <div class="col-md-6 mb-3 can-tutor-field">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" name="can_tutor" value="1" id="can_tutor" {{ old('can_tutor') ? 'checked' : '' }}>
                            <label class="form-check-label" for="can_tutor">Permitir que también sea tutor académico asignable</label>
                        </div>
                    </div>

                {{-- Botones para crear o cancelar. --}}
                </div>
                <button class="btn btn-primary">Crear usuario</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
{{-- Visibilidad dinámica de campos según el rol. --}}
@push('scripts')
<script>
function toggleUserFields() {
    const role = document.getElementById('role').value;

    document.querySelectorAll('.role-field').forEach(el => {
        el.style.display = el.dataset.role === role ? '' : 'none';
    });

    document.querySelectorAll('.person-field').forEach(el => {
        el.style.display = role === 'admin' ? 'none' : '';
    });

    document.querySelectorAll('.tutor-type-field').forEach(el => {
        el.style.display = 'none';
    });

    document.querySelectorAll('.can-tutor-field').forEach(el => {
        el.style.display = role === 'coordinador' ? '' : 'none';
    });

    const label = document.getElementById('email-label');
    if (label) {
        label.textContent = (role === 'coordinador' || role === 'tutor')
            ? 'Correo institucional del docente'
            : 'Correo de la cuenta';
    }
}

document.getElementById('role').addEventListener('change', toggleUserFields);
toggleUserFields();
</script>
@endpush
