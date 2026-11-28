@extends('layouts.app')
@section('title', 'Prácticas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Prácticas</h1>
    @if (auth()->user()->isStudent())
        <a href="{{ route('practices.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nueva postulación</a>
    @endif
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Código</th><th>Estudiante</th><th>Empresa</th><th>Tutor</th><th>Inicio</th><th>Fin</th><th>Horas</th><th>Estado</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($practices as $p)
                <tr>
                    <td><a href="{{ route('practices.show', $p) }}">{{ $p->code }}</a>@if ($p->semester)<br><small class="text-muted">{{ $p->semesterLabel() }}</small>@endif</td>
                    <td>{{ $p->student->user->name }}</td>
                    <td>{{ $p->company->name }}</td>
                    <td>{{ $p->tutor?->displayName() ?? '—' }}</td>
                    <td>{{ $p->start_date->format('d/m/Y') }}</td>
                    <td>{{ $p->end_date->format('d/m/Y') }}</td>
                    <td>{{ $p->approvedHours() }} / {{ $p->requiredHours() }}</td>
                    <td><span class="badge bg-{{ $p->status === 'completada' ? 'success' : ($p->status === 'en_curso' ? 'primary' : ($p->status === 'rechazada' ? 'danger' : 'secondary')) }}">{{ ucfirst($p->status) }}</span></td>
                    <td><a href="{{ route('practices.show', $p) }}" class="btn btn-sm btn-outline-primary">Ver</a></td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-4">No hay prácticas registradas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $practices->links() }}</div>
@endsection
