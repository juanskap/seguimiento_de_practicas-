@extends('layouts.app')
{{-- Formulario para establecer una nueva contraseña con el token recibido. --}}

@section('title', 'Restablecer contraseña')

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

            {{-- Tarjeta con el formulario de nueva contraseña. --}}
            <div class="card auth-card">
                <div class="card-header text-white text-center">
                    <h4 class="mb-0"><i class="bi bi-key-fill"></i> Nueva contraseña</h4>
                </div>
                <div class="card-body">
                    {{-- Formulario de restablecimiento. --}}
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope-at"></i></span>
                                <input type="email" class="form-control" id="email" name="email" value="{{ $email }}" required autofocus autocomplete="username">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Nueva contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required minlength="8" autocomplete="new-password">
                                <button class="btn auth-toggle" type="button" data-toggle-password="#password" aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password">
                                <button class="btn auth-toggle" type="button" data-toggle-password="#password_confirmation" aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn auth-btn text-white w-100">Guardar contraseña</button>
                    </form>
                    {{-- Enlace para solicitar otro enlace de recuperación. --}}
                    <hr>
                    <div class="auth-links text-center">
                        <p class="mb-0"><a href="{{ route('password.request') }}">Solicitar otro enlace</a></p>
                    </div>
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
