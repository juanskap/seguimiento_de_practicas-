@extends('layouts.app')
{{-- Perfil del usuario autenticado con sus datos y foto. --}}
@section('title', 'Mi perfil')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1">Mi perfil</h1>
        <p class="text-muted mb-0">Información de la cuenta con la que estás trabajando.</p>
    </div>
    <a href="{{ url()->previous() ?: route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Volver</a>
</div>

{{-- Tarjeta de identidad y foto de perfil. --}}
<div class="row g-3">
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-body text-center">
                @if ($user->avatarUrl())
                    <img src="{{ $user->avatarUrl() }}" alt="Foto de {{ $user->name }}" class="rounded-circle mb-3" style="width: 96px; height: 96px; object-fit: cover;">
                @else
                    <div class="display-1 text-secondary mb-2"><i class="bi bi-person-circle"></i></div>
                @endif
                <h5 class="mb-1">{{ $user->name }}</h5>
                <p class="text-muted mb-1">{{ $user->email }}</p>
                <span class="badge bg-primary">{{ $user->roleLabel() }}</span>
                <hr>
                <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" class="mb-3">
                    @csrf
                    <label class="form-label small text-muted">Foto de perfil</label>
                    <input type="file" class="form-control form-control-sm mb-2" name="avatar" accept="image/jpeg,image/png,image/webp" required>
                    <button class="btn btn-outline-dark btn-sm" type="submit"><i class="bi bi-camera"></i> Subir foto</button>
                    <div class="form-text">JPG, PNG o WEBP. Máximo 2 MB.</div>
                </form>
                <a href="{{ route('password.change') }}" class="btn btn-outline-dark btn-sm">
                    <i class="bi bi-key"></i> Cambiar contraseña
                </a>
            </div>
        </div>
    </div>

    {{-- Datos registrados según el rol. --}}
    <div class="col-md-7">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Datos registrados</h5></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Nombre</dt>
                    <dd class="col-sm-8">{{ $user->name }}</dd>

                    <dt class="col-sm-4">Correo</dt>
                    <dd class="col-sm-8">{{ $user->email }}</dd>

                    <dt class="col-sm-4">Perfil</dt>
                    <dd class="col-sm-8">{{ $user->roleLabel() }}</dd>

                    {{-- Datos del estudiante. --}}
                    @if ($user->student)
                        <dt class="col-sm-4">Código de estudiante</dt>
                        <dd class="col-sm-8">{{ $user->student->student_code ?: '—' }}</dd>

                        <dt class="col-sm-4">Cédula</dt>
                        <dd class="col-sm-8">{{ $user->student->document_number ?: '—' }}</dd>

                        <dt class="col-sm-4">Carrera</dt>
                        <dd class="col-sm-8">{{ $user->student->career ?: '—' }}</dd>

                        <dt class="col-sm-4">Período</dt>
                        <dd class="col-sm-8">{{ $user->student->period ?: '—' }}</dd>

                        <dt class="col-sm-4">Semestre</dt>
                        <dd class="col-sm-8">{{ $user->student->cycle ?: '—' }}</dd>

                        <dt class="col-sm-4">Teléfono</dt>
                        <dd class="col-sm-8">{{ $user->student->phone ?: '—' }}</dd>

                        <dt class="col-sm-4">Dirección</dt>
                        <dd class="col-sm-8">{{ $user->student->address ?: '—' }}</dd>
                    @endif

                    {{-- Datos del tutor. --}}
                    @if ($user->tutor)
                        <dt class="col-sm-4">Tipo de tutoría</dt>
                        <dd class="col-sm-8">{{ $user->tutor->isAcademic() ? 'Académica' : 'Empresarial' }}</dd>

                        <dt class="col-sm-4">Cédula</dt>
                        <dd class="col-sm-8">{{ $user->tutor->document_number ?: '—' }}</dd>

                        <dt class="col-sm-4">Teléfono</dt>
                        <dd class="col-sm-8">{{ $user->tutor->phone ?: '—' }}</dd>

                        <dt class="col-sm-4">Cargo</dt>
                        <dd class="col-sm-8">{{ $user->tutor->position ?: '—' }}</dd>

                        <dt class="col-sm-4">Empresa</dt>
                        <dd class="col-sm-8">{{ $user->tutor->company?->name ?: '—' }}</dd>
                    @endif

                    {{-- Datos del administrador. --}}
                    @if ($user->isAdmin())
                        <dt class="col-sm-4">Responsable de prácticas</dt>
                        <dd class="col-sm-8">{{ config('institute.responsible') }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
