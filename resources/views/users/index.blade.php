@extends('layouts.app')
{{-- Listado y filtrado de usuarios (administración). --}}
@section('title', 'Usuarios')
@section('content')
{{-- Encabezado y acceso a nuevo usuario. --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">Usuarios</h1>
        <p class="text-muted mb-0">Busca por nombre, correo, cédula, código de estudiante o rol.</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo usuario</a>
</div>
{{-- Buscador de usuarios. --}}
<form method="GET" action="{{ route('users.index') }}" class="card border-0 mb-3">
    @if ($role)
        <input type="hidden" name="role" value="{{ $role }}">
    @endif
    <div class="card-body d-flex flex-wrap align-items-center gap-2">
        <div class="input-group flex-grow-1" style="max-width: 640px;">
            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
            <input type="search" name="search" value="{{ $search }}" class="form-control"
                   placeholder="Buscar por nombre, correo, cédula, código o rol"
                   aria-label="Buscar usuarios" autocomplete="off">
            <button class="btn btn-primary px-3" type="submit">Buscar</button>
        </div>
        @if ($search !== '')
            <a href="{{ route('users.index', $role ? ['role' => $role] : []) }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-lg me-1"></i> Limpiar
            </a>
        @endif
        <span class="text-muted small ms-auto">
            @if ($search !== '')
                {{ $users->total() }} resultado(s) para “{{ $search }}”
            @else
                {{ $users->total() }} usuario(s)
            @endif
        </span>
    </div>
</form>
{{-- Filtros por rol. --}}
<div class="mb-3">
    <a href="{{ route('users.index', $search !== '' ? ['search' => $search] : []) }}" class="btn btn-sm {{ ! $role ? 'btn-dark' : 'btn-outline-dark' }}">Todos</a>
    @foreach (['coordinador','tutor','estudiante'] as $r)
        <a href="{{ route('users.index', array_filter(['role' => $r, 'search' => $search])) }}" class="btn btn-sm {{ $role === $r ? 'btn-dark' : 'btn-outline-dark' }}">{{ ['coordinador' => 'Coordinador', 'tutor' => 'Tutor académico', 'admin' => 'Administrador'][$r] ?? ucfirst($r) }}</a>
    @endforeach
</div>
{{-- Tabla de usuarios. --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th></th></tr></thead>
            <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $user->name }}</div>
                        {{-- Datos de identificación según el perfil del usuario. --}}
                        @if ($user->student)
                            <small class="text-muted">
                                {{ $user->student->student_code ?? '—' }}
                                @if ($user->student->document_number)
                                    · {{ $user->student->document_number }}
                                @endif
                            </small>
                        @elseif ($user->tutor)
                            <small class="text-muted">{{ $user->tutor->document_number }}</small>
                        @endif
                    </td>
                    <td>{{ $user->email }}</td>
                    <td><span class="badge bg-info text-dark">{{ ['coordinador' => 'Coordinador', 'tutor' => 'Tutor académico', 'admin' => 'Administrador'][$user->role] ?? ucfirst($user->role) }}</span></td>
                    <td><span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">{{ $user->is_active ? 'Activo' : 'Inactivo' }}</span></td>
                    {{-- Acciones de activación y eliminación. --}}
                    <td>
                        <form class="d-inline" action="{{ route('users.toggle', $user) }}" method="POST">@csrf<button class="btn btn-sm btn-outline-warning">{{ $user->is_active ? 'Desactivar' : 'Activar' }}</button></form>
                        <form class="d-inline" action="{{ route('users.destroy', $user) }}" method="POST">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar usuario?')">Eliminar</button></form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        @if ($search !== '')
                            No se encontraron usuarios para <strong>{{ $search }}</strong>.
                            <a href="{{ route('users.index') }}" class="ms-1">Ver todos</a>
                        @else
                            No hay usuarios.
                        @endif
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
{{-- Paginación con el mismo estilo Bootstrap 5 del panel. --}}
<div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection
