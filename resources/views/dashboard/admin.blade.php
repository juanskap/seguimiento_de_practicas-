@extends('layouts.app')
@section('title', 'Panel de control')

@section('content')
<h1 class="h3 mb-4"><i class="bi bi-grid-1x2 text-primary me-2"></i> Panel de control</h1>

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
    <div class="col-md-4 col-lg-2">
        <div class="card border-{{ $color }} h-100">
            <div class="card-body text-center">
                <i class="bi bi-{{ $icon }} fs-3 text-{{ $color }}"></i>
                <div class="fs-3 fw-bold">{{ $value }}</div>
                <small class="text-muted">{{ $label }}</small>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header"><h5 class="mb-0">Prácticas recientes</h5></div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Estudiante</th><th>Empresa</th><th>Inicio</th><th>Fin</th><th>Estado</th><th></th></tr></thead>
            <tbody>
            @forelse ($recentPractices as $p)
                <tr>
                    <td><a href="{{ route('practices.show', $p) }}">{{ $p->code }}</a></td>
                    <td>{{ $p->student->user->name }}</td>
                    <td>{{ $p->company->name }}</td>
                    <td>{{ $p->start_date->format('d/m/Y') }}</td>
                    <td>{{ $p->end_date->format('d/m/Y') }}</td>
                    <td><span class="badge bg-{{ $p->status === 'completada' ? 'success' : ($p->status === 'en_curso' ? 'primary' : 'secondary') }}">{{ ucfirst($p->status) }}</span></td>
                    <td><a href="{{ route('practices.show', $p) }}" class="btn btn-sm btn-outline-primary">Ver</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-3">No hay prácticas registradas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
