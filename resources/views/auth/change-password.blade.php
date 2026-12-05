@extends('layouts.app')
{{-- Permite al usuario autenticado cambiar su contraseña. --}}

@section('title', 'Cambiar contraseña')

@section('content')
{{-- Tarjeta centrada con el formulario de cambio. --}}
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white text-center">
                <h4 class="mb-0"><i class="bi bi-key-fill"></i> Cambiar contraseña</h4>
            </div>
            <div class="card-body">
                {{-- Formulario de contraseña actual y nueva. --}}
                <form method="POST" action="{{ route('password.change.update') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Contraseña actual</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Nueva contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="8">
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required minlength="8">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Actualizar contraseña</button>
                </form>
                {{-- Enlace para volver al panel. --}}
                <hr>
                <p class="text-center mb-0"><a href="{{ route('dashboard') }}">Volver al panel</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
