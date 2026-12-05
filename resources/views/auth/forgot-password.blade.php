@extends('layouts.app')
{{-- Formulario para solicitar el enlace de recuperación de contraseña. --}}

@section('title', 'Recuperar contraseña')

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

            {{-- Tarjeta con el formulario de recuperación. --}}
            <div class="card auth-card">
                <div class="card-header text-white text-center">
                    <h4 class="mb-0"><i class="bi bi-key-fill"></i> Recuperar contraseña</h4>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        Ingresa el correo con el que ingresas al sistema. Te enviaremos un enlace para crear una contraseña nueva.
                    </p>
                    {{-- Formulario de correo electrónico. --}}
                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope-at"></i></span>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                            </div>
                        </div>
                        <button type="submit" class="btn auth-btn text-white w-100">Enviar enlace</button>
                    </form>
                    <hr>
                    {{-- Enlace para volver al inicio de sesión. --}}
                    <div class="auth-links text-center">
                        <p class="mb-0"><a href="{{ route('login') }}">Volver al inicio de sesión</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
