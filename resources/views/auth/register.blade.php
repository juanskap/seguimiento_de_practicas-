@extends('layouts.app')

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
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="name">Nombre completo</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="email">Correo electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope-at"></i></span>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="alert alert-info mb-0 h-100">
                                <i class="bi bi-info-circle"></i> Tu código de estudiante se asigna automáticamente al crear la cuenta.
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Tipo de documento</label>
                            <select class="form-select" name="document_type">
                                <option value="DNI">DNI</option>
                                <option value="CE">CE</option>
                                <option value="Pasaporte">Pasaporte</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">N° de cédula</label>
                            <input type="text" class="form-control" name="document_number" value="{{ old('document_number') }}" required>
                            <div class="form-text">Cada cédula solo puede tener una cuenta.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Carrera</label>
                            <input type="text" class="form-control" name="career" value="{{ old('career') }}" placeholder="Ej. Desarrollo de Software">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Período</label>
                            <input type="text" class="form-control" name="period" value="{{ old('period') }}" placeholder="Ej. I PAO 2026">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Paralelo</label>
                            <input type="text" class="form-control" name="parallel" value="{{ old('parallel') }}" maxlength="10">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Ciclo</label>
                            <input type="text" class="form-control" name="cycle" value="{{ old('cycle') }}" maxlength="20">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" class="form-control" name="phone" value="{{ old('phone') }}">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Dirección</label>
                            <input type="text" class="form-control" name="address" value="{{ old('address') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="password">Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required autocomplete="new-password">
                                <button class="btn auth-toggle" type="button" data-toggle-password="#password" aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="password_confirmation">Confirmar contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                                <button class="btn auth-toggle" type="button" data-toggle-password="#password_confirmation" aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn auth-btn text-white">Crear cuenta</button>
                    <a href="{{ route('login') }}" class="btn auth-links">Ya tengo cuenta</a>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection

@push('scripts')
    @include('auth.partials.password-toggle')
@endpush
