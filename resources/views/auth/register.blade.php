@extends('layouts.app')
{{-- Registro público de estudiantes con sus datos personales y académicos. --}}

@section('title', 'Registro de estudiante')

@section('body_class', 'auth-page')

@push('styles')
    @include('auth.partials.style')
@endpush

@section('content')
<div class="auth-shell">
<div class="row justify-content-center w-100">
    <div class="col-md-8">
        <div class="card auth-card">
            <div class="card-header text-white text-center">
                <h4 class="mb-0">Registro de estudiante</h4>
            </div>
            <div class="card-body">
                {{-- Formulario de registro. --}}
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="row g-2">
                        {{-- Datos personales del estudiante. --}}
                        <div class="col-12">
                            <div class="small fw-semibold text-primary mb-1"><i class="bi bi-person-vcard me-1"></i>Datos personales</div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label mb-1" for="name">Nombre completo</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-primary-subtle text-primary"><i class="bi bi-person-fill"></i></span>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label mb-1" for="email">Correo electrónico</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-primary-subtle text-primary"><i class="bi bi-envelope-at"></i></span>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                            </div>
                        </div>
                        <input type="hidden" name="document_type" value="Cédula">
                        <div class="col-md-4 mb-2">
                            <label class="form-label mb-1" for="document_number">N° de cédula</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-info-subtle text-info"><i class="bi bi-card-text"></i></span>
                                <input type="text" class="form-control" id="document_number" name="document_number" value="{{ old('document_number') }}" required>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label mb-1" for="student_code_preview">Código (vista previa)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-success-subtle text-success"><i class="bi bi-hash"></i></span>
                                <input type="text" class="form-control bg-light" id="student_code_preview" value="{{ $studentCodePreview ?? 'Automático' }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label mb-1" for="phone">Teléfono</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-info-subtle text-info"><i class="bi bi-telephone"></i></span>
                                <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}">
                            </div>
                        </div>

                        {{-- Datos académicos. --}}
                        <div class="col-12 mt-1">
                            <div class="small fw-semibold text-primary mb-1"><i class="bi bi-mortarboard me-1"></i>Datos académicos</div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label mb-1" for="career">Carrera</label>
                            <input type="text" class="form-control form-control-sm" id="career" name="career" value="{{ old('career') }}" placeholder="Ej. Desarrollo de Software">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="form-label mb-1" for="period">Período</label>
                            <input type="text" class="form-control form-control-sm" id="period" name="period" value="{{ old('period') }}" placeholder="I PAO 2026">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="form-label mb-1" for="parallel">Paralelo</label>
                            <input type="text" class="form-control form-control-sm" id="parallel" name="parallel" value="{{ old('parallel') }}" maxlength="10">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="form-label mb-1" for="cycle">Semestre</label>
                            <input type="text" class="form-control form-control-sm" id="cycle" name="cycle" value="{{ old('cycle') }}" maxlength="20">
                        </div>
                        <div class="col-12 mb-2">
                            <label class="form-label mb-1" for="address">Dirección</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-secondary-subtle text-secondary"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" class="form-control" id="address" name="address" value="{{ old('address') }}">
                            </div>
                        </div>

                        {{-- Contraseña y confirmación. --}}
                        <div class="col-12 mt-1">
                            <div class="small fw-semibold text-primary mb-1"><i class="bi bi-shield-lock me-1"></i>Seguridad</div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label mb-1" for="password">Contraseña</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-warning-subtle text-warning"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required autocomplete="new-password">
                                <button class="btn auth-toggle" type="button" data-toggle-password="#password" aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label mb-1" for="password_confirmation">Confirmar contraseña</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-warning-subtle text-warning"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                                <button class="btn auth-toggle" type="button" data-toggle-password="#password_confirmation" aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    {{-- Botones para crear la cuenta o volver al login. --}}
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn auth-btn text-white px-4"><i class="bi bi-person-plus me-1"></i>Crear cuenta</button>
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-in-right me-1"></i>Ya tengo cuenta</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection

{{-- Script para mostrar u ocultar las contraseñas. --}}
@push('scripts')
    @include('auth.partials.password-toggle')
@endpush
