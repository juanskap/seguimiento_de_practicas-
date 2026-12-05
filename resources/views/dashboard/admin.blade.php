@extends('layouts.app')
{{-- Panel de control con indicadores globales para administración y coordinación. --}}
@section('title', 'Panel de control')

{{-- Estilos propios del panel del coordinador. --}}
@push('styles')
<style>
    /* Tarjetas de estadísticas con realce suave al pasar el mouse. */
    .coordinator-stat {
        border: 0;
        border-radius: 1rem;
        transition: transform .15s ease, box-shadow .15s ease;
    }

    .coordinator-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 1rem 2rem rgba(15, 23, 42, .12);
    }

    .coordinator-stat .stat-icon {
        width: 42px;
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: .85rem;
        font-size: 1.2rem;
    }

    /* Buscador de estudiantes. */
    .coordinator-search .input-group-text {
        border-right: 0;
    }

    .coordinator-search .form-control {
        border-left: 0;
    }

    /* Tabla de prácticas con filas más cómodas de leer. */
    .coordinator-table tbody td {
        vertical-align: middle;
    }
</style>
@endpush

@section('content')
{{-- Encabezado del panel con saludo y acceso a reportes. --}}
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1"><i class="bi bi-grid-1x2 text-primary me-2"></i> Panel de control</h1>
        <p class="text-muted mb-0">Bienvenido, {{ auth()->user()->name }}. Revisa el estado de las prácticas y filtra a los estudiantes.</p>
    </div>
    <a href="{{ route('reports.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-bar-chart-line me-1"></i> Ver reportes
    </a>
</div>

{{-- Buscador por nombre, cédula, código de estudiante o empresa. --}}
<form method="GET" action="{{ route('dashboard') }}" class="card coordinator-search border-0 mb-4">
    <div class="card-body d-flex flex-wrap align-items-center gap-2">
        <div class="input-group flex-grow-1" style="max-width: 640px;">
            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
            <input type="search" name="search" value="{{ $search }}" class="form-control"
                   placeholder="Buscar por nombre, cédula o código de estudiante"
                   aria-label="Buscar estudiantes" autocomplete="off">
            <button class="btn btn-primary px-3" type="submit">Buscar</button>
        </div>
        @if ($search !== '')
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-lg me-1"></i> Limpiar
            </a>
        @endif
        <span class="text-muted small ms-auto">
            @if ($search !== '')
                {{ $recentPractices->total() }} resultado(s) para “{{ $search }}”
            @else
                {{ $recentPractices->total() }} práctica(s) registrada(s)
            @endif
        </span>
    </div>
</form>

{{-- Tarjetas de estadísticas generales. --}}
<div class="row g-3 mb-4">
    @foreach([
        ['Estudiantes', $stats['students'], 'people', 'primary'],
        ['Prácticas', $stats['practices'], 'clipboard-data', 'info'],
        ['En curso', $stats['in_progress'], 'hourglass-split', 'warning'],
        ['Completadas', $stats['completed'], 'check-circle', 'success'],
        ['Certificados', $stats['certificates'], 'award', 'dark'],
        ['Certificados 96 h', $stats['certificates_96'], 'award', 'info'],
        ['Certificados 144 h', $stats['certificates_144'], 'award', 'success'],
        ['Avances por aprobar', $stats['pending_advances'], 'clock-history', 'danger'],
    ] as [$label, $value, $icon, $color])
    <div class="col-6 col-md-3 col-xl-2">
        <div class="card coordinator-stat h-100 bg-{{ $color }}-subtle">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="text-muted small text-uppercase">{{ $label }}</div>
                        <div class="fs-3 fw-bold text-{{ $color }}-emphasis">{{ $value }}</div>
                    </div>
                    <span class="stat-icon bg-white text-{{ $color }} shadow-sm">
                        <i class="bi bi-{{ $icon }}"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Tabla de prácticas recientes con búsqueda y paginación. --}}
<div class="card border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0"><i class="bi bi-clock-history text-primary me-1"></i> Prácticas recientes</h5>
        <span class="badge bg-primary-subtle text-primary-emphasis">{{ $recentPractices->total() }} registro(s)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover coordinator-table mb-0">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Estudiante</th>
                    <th>Empresa</th>
                    <th>Inicio</th>
                    <th>Fin</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($recentPractices as $p)
                <tr>
                    <td>
                        <a href="{{ route('practices.show', $p) }}" class="fw-semibold">{{ $p->code }}</a>
                        @if ($p->semester)
                            <br><small class="text-muted">{{ $p->semesterLabel() }}</small>
                        @endif
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $p->student?->user?->name ?? '—' }}</div>
                        <small class="text-muted">
                            {{ $p->student?->student_code ?? '—' }}
                            @if ($p->student?->document_number)
                                · {{ $p->student->document_number }}
                            @endif
                        </small>
                    </td>
                    <td>{{ $p->company?->name ?? '—' }}</td>
                    <td>{{ $p->start_date?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $p->end_date?->format('d/m/Y') ?? '—' }}</td>
                    <td>
                        <span class="badge bg-{{ $p->status === 'completada' ? 'success' : ($p->status === 'en_curso' ? 'primary' : ($p->status === 'rechazada' ? 'danger' : 'secondary')) }}">
                            {{ ucfirst(str_replace('_', ' ', $p->status)) }}
                        </span>
                    </td>
                    <td><a href="{{ route('practices.show', $p) }}" class="btn btn-sm btn-outline-primary">Ver</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        @if ($search !== '')
                            No se encontraron prácticas para <strong>{{ $search }}</strong>.
                            <a href="{{ route('dashboard') }}" class="ms-1">Ver todas</a>
                        @else
                            No hay prácticas registradas.
                        @endif
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($recentPractices->total() > 0)
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">
                Mostrando {{ $recentPractices->firstItem() }}–{{ $recentPractices->lastItem() }}
                de {{ $recentPractices->total() }} registros
            </small>
            @if ($recentPractices->hasPages())
                {{ $recentPractices->links('pagination::bootstrap-5') }}
            @endif
        </div>
    @endif
</div>
@endsection
