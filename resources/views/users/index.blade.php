@extends('layouts.app')
@section('title', 'Usuarios')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Usuarios</h1>
    <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo usuario</a>
</div>
<div class="mb-3">
    <a href="{{ route('users.index') }}" class="btn btn-sm {{ ! $role ? 'btn-dark' : 'btn-outline-dark' }}">Todos</a>
    @foreach (['coordinador','tutor','estudiante'] as $r)
        <a href="{{ route('users.index', ['role' => $r]) }}" class="btn btn-sm {{ $role === $r ? 'btn-dark' : 'btn-outline-dark' }}">{{ ['coordinador' => 'Coordinador', 'tutor' => 'Tutor académico', 'admin' => 'Administrador'][$r] ?? ucfirst($r) }}</a>
    @endforeach
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th></th></tr></thead>
            <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><span class="badge bg-info text-dark">{{ ['coordinador' => 'Coordinador', 'tutor' => 'Tutor académico', 'admin' => 'Administrador'][$user->role] ?? ucfirst($user->role) }}</span></td>
                    <td><span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">{{ $user->is_active ? 'Activo' : 'Inactivo' }}</span></td>
                    <td>
                        <form class="d-inline" action="{{ route('users.toggle', $user) }}" method="POST">@csrf<button class="btn btn-sm btn-outline-warning">{{ $user->is_active ? 'Desactivar' : 'Activar' }}</button></form>
                        <form class="d-inline" action="{{ route('users.destroy', $user) }}" method="POST">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar usuario?')">Eliminar</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No hay usuarios.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
