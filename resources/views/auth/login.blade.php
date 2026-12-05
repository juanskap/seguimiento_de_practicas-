@extends('layouts.app')
{{-- Pantalla de inicio de sesión para todos los roles del sistema. --}}

@section('title', 'Iniciar sesión')

@section('body_class', 'auth-page')

@push('styles')
    @include('auth.partials.style')
@endpush

@section('content')
{{-- Contenedor centrado con la marca institucional. --}}
<div class="auth-shell">
    <div class="row justify-content-center w-100">
        <div class="col-md-5">
            <div class="text-center auth-brand">
                <img src="{{ asset('images/logo-instituto.png') }}" alt="Logo del instituto" class="auth-logo mb-3">
                <div>
                    <span class="d-block fw-bold fs-5 text-dark">Instituto Superior Tecnológico &ldquo;El Libertador&rdquo;</span>
                    <span class="d-block text-muted small">Seguimiento de Prácticas Preprofesionales</span>
                </div>
            </div>

            {{-- Tarjeta con el formulario de acceso. --}}
            <div class="card auth-card">
                <div class="card-header text-white text-center">
                    <h4 class="mb-1"><i class="bi bi-mortarboard-fill"></i> Iniciar sesión</h4>
                    <p class="mb-0 small opacity-75">Accede con tu cuenta institucional o de estudiante.</p>
                </div>
                <div class="card-body">
                    {{-- Formulario de credenciales. --}}
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope-at"></i></span>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                                <button class="btn auth-toggle" type="button" data-toggle-password="#password" aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Recordarme</label>
                        </div>
                        <button type="submit" class="btn auth-btn text-white w-100">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Ingresar
                        </button>
                    </form>
                    {{-- Enlaces de registro y recuperación de contraseña. --}}
                    <hr>
                    <div class="auth-links text-center">
                        <p class="mb-2">¿Eres estudiante? <a href="{{ route('register') }}">Regístrate aquí</a></p>
                        <p class="mb-0"><a href="{{ route('password.request') }}">Olvidé mi contraseña</a></p>
                    </div>
                </div>
            </div>

            {{-- Pie de página de la pantalla de acceso. --}}
            <p class="text-center auth-footer small mt-4 mb-0">&copy; {{ date('Y') }} ISTEL · Prácticas Preprofesionales</p>
        </div>
    </div>
</div>
@endsection

{{-- Script para mostrar u ocultar la contraseña. --}}
@push('scripts')
    @include('auth.partials.password-toggle')
@endpush
