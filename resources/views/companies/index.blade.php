@extends('layouts.app')
{{-- Listado y filtrado de empresas (administración). --}}
@section('title', 'Empresas')
@section('content')
{{-- Encabezado con acceso a nueva empresa. --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Empresas</h1>
    <a href="{{ route('companies.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nueva empresa</a>
</div>
{{-- Filtros por estado del convenio. --}}
<div class="mb-3">
    @foreach (['' => 'Todas', 'firmado' => 'Convenio firmado', 'en_proceso' => 'En proceso', 'sin_convenio' => 'Sin convenio'] as $value => $label)
        <a href="{{ route('companies.index', $value ? ['agreement_status' => $value] : []) }}" class="btn btn-sm {{ ($status ?? '') === $value ? 'btn-dark' : 'btn-outline-dark' }}">{{ $label }}</a>
    @endforeach
</div>
{{-- Tabla de empresas registradas. --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nombre</th><th>RUC</th><th>Correo</th><th>Teléfono</th><th>Supervisor empresarial</th><th>Convenio</th><th>Prácticas</th><th>Cupo</th><th>Estado</th><th></th></tr></thead>
            <tbody>
            @forelse ($companies as $company)
                <tr>
                    <td>{{ $company->name }}</td>
                    <td>{{ $company->ruc ?? '—' }}</td>
                    <td>{{ $company->email ?? '—' }}</td>
                    <td>{{ $company->phone ?? '—' }}</td>
                    <td>{{ $company->supervisor?->displayName() ?? '—' }}</td>
                    <td>
                        @php
                            $labels = ['firmado' => 'Firmado', 'en_proceso' => 'En proceso', 'sin_convenio' => 'Sin convenio'];
                            $colors = ['firmado' => 'success', 'en_proceso' => 'warning', 'sin_convenio' => 'secondary'];
                        @endphp
                        <span class="badge bg-{{ $colors[$company->agreement_status] ?? 'secondary' }}">{{ $labels[$company->agreement_status] ?? 'Sin convenio' }}</span>
                        @if ($company->agreement_number)<br><small class="text-muted">{{ $company->agreement_number }}</small>@endif
                        @if ($company->agreement_date)<br><small class="text-muted">{{ $company->agreement_date->format('d/m/Y') }}</small>@endif
                    </td>
                    <td>{{ $company->practices_count }}</td>
                    <td>
                        <span class="badge bg-{{ $company->isFull() ? 'danger' : 'info' }}">
                            {{ $company->occupiedSlots() }}/{{ $company->capacity }}
                        </span>
                        <small class="text-muted d-block">{{ $company->availableSlots() }} disponibles</small>
                    </td>
                    <td><span class="badge bg-{{ $company->is_active ? 'success' : 'secondary' }}">{{ $company->is_active ? 'Activa' : 'Inactiva' }}</span></td>
                    {{-- Acciones de edición y eliminación. --}}
                    <td>
                        <a href="{{ route('companies.edit', $company) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        <form class="d-inline" action="{{ route('companies.destroy', $company) }}" method="POST">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar empresa?')">Eliminar</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="10" class="text-center text-muted py-4">No hay empresas registradas con este filtro.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
{{-- Paginación. --}}
<div class="mt-3">{{ $companies->links() }}</div>
@endsection
