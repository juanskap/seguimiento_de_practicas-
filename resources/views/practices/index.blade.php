@extends('layouts.app')
{{-- Listado de prácticas agrupadas por estudiante. --}}
@section('title', 'Prácticas')

@section('content')
{{-- Encabezado y acceso a nueva postulación. --}}
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h3 mb-1"><i class="bi bi-clipboard2-check me-2 text-primary"></i>Prácticas</h1>
        <p class="text-muted small mb-0">Agrupadas por estudiante para revisar su progreso con facilidad.</p>
    </div>
    @if (auth()->user()->isStudent())
        <a href="{{ route('practices.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nueva postulación</a>
    @endif
</div>

{{-- Filtros por estado de la práctica. --}}
<div class="mb-3 d-flex flex-wrap gap-2">
    <a href="{{ route('practices.index', ['filter' => 'activas']) }}" class="btn btn-sm {{ ($filter ?? 'activas') === 'activas' ? 'btn-primary' : 'btn-outline-primary' }}">
        <i class="bi bi-hourglass-split me-1"></i> Activas
    </a>
    <a href="{{ route('practices.index', ['filter' => 'completadas']) }}" class="btn btn-sm {{ ($filter ?? '') === 'completadas' ? 'btn-success' : 'btn-outline-success' }}">
        <i class="bi bi-check2-circle me-1"></i> Completadas
    </a>
    <a href="{{ route('practices.index', ['filter' => 'todas']) }}" class="btn btn-sm {{ ($filter ?? '') === 'todas' ? 'btn-dark' : 'btn-outline-dark' }}">
        <i class="bi bi-list-ul me-1"></i> Todas
    </a>
</div>

{{-- Tarjetas agrupadas por estudiante. --}}
@forelse ($groupedPractices as $studentId => $studentPractices)
    @php
        $student = $studentPractices->first()->student;
        $collapseId = 'student-practices-' . $studentId;
        $activeCount = $studentPractices->where('status', '!=', 'completada')->count();
        $completedCount = $studentPractices->where('status', 'completada')->count();
    @endphp
    <div class="card mb-3 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <button class="btn btn-link text-decoration-none p-0 fw-semibold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="false" aria-controls="{{ $collapseId }}">
                    <i class="bi bi-chevron-down me-1 text-primary"></i>
                    <i class="bi bi-person-circle me-1"></i>{{ $student->user->name }}
                </button>
                <div class="small text-muted ms-4">
                    {{ $student->student_code }} · {{ $studentPractices->count() }} práctica(s)
                    @if ($activeCount) <span class="badge bg-primary-subtle text-primary ms-1">{{ $activeCount }} activa(s)</span> @endif
                    @if ($completedCount) <span class="badge bg-success-subtle text-success ms-1">{{ $completedCount }} completada(s)</span> @endif
                </div>
            </div>
            <span class="text-muted small">Clic para ver/ocultar</span>
        </div>
        <div id="{{ $collapseId }}" class="collapse">
            {{-- Tabla de prácticas del estudiante. --}}
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th>Código</th><th>Empresa</th><th>Tutor</th><th>Inicio</th><th>Fin</th><th>Horas</th><th>Estado</th><th></th></tr>
                    </thead>
                    <tbody>
                    @foreach ($studentPractices as $p)
                        <tr>
                            <td>
                                <a href="{{ route('practices.show', $p) }}" class="fw-semibold">{{ $p->code }}</a>
                                @if ($p->semester)<br><small class="text-muted">{{ $p->semesterLabel() }}</small>@endif
                            </td>
                            <td>{{ $p->company->name }}</td>
                            <td>{{ $p->tutor?->displayName() ?? '—' }}</td>
                            <td>{{ $p->start_date->format('d/m/Y') }}</td>
                            <td>{{ $p->end_date->format('d/m/Y') }}</td>
                            <td>{{ $p->approvedHours() }} / {{ $p->requiredHours() }}</td>
                            <td><span class="badge bg-{{ $p->status === 'completada' ? 'success' : ($p->status === 'en_curso' ? 'primary' : ($p->status === 'rechazada' ? 'danger' : 'secondary')) }}">{{ ucfirst(str_replace('_', ' ', $p->status)) }}</span></td>
                            <td><a href="{{ route('practices.show', $p) }}" class="btn btn-sm btn-outline-primary">Ver</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@empty
    <div class="card">
        <div class="card-body text-center text-muted py-4">No hay prácticas registradas para este filtro.</div>
    </div>
@endforelse
@endsection
