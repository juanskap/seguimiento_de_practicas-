@extends('layouts.app')
 {{-- Panel del tutor con sus prácticas asignadas y avances pendientes. --}}
@section('title', 'Panel del tutor')

@section('content')
<h1 class="h3 mb-4"><i class="bi bi-person-check text-primary me-2"></i> Panel del tutor</h1>

 {{-- Aviso de avances por revisar. --}}
@if ($pending > 0)
    <div class="alert alert-warning">
        <i class="bi bi-clock-history"></i> Tienes <strong>{{ $pending }}</strong> avance(s) por revisar.
    </div>
@endif

 {{-- Tarjetas de prácticas asignadas. --}}
<div class="row g-3">
@forelse ($practices as $p)
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between">
                <strong>{{ $p->student->user->name }}</strong>
                <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $p->status)) }}</span>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Empresa:</strong> {{ $p->company->name }}</p>
                <p class="mb-2"><strong>Periodo:</strong> {{ $p->start_date->format('d/m/Y') }} al {{ $p->end_date->format('d/m/Y') }}</p>
                @foreach ($p->stages as $stage)
                    <div class="mb-2">
                        <small>{{ $stage->label() }}: {{ $stage->approvedHours() }}/{{ $stage->required_hours }} h</small>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" style="width: {{ $stage->progressPercent() }}%"></div>
                        </div>
                    </div>
                @endforeach
                <a href="{{ route('practices.show', $p) }}" class="btn btn-sm btn-primary">Revisar avances</a>
            </div>
        </div>
    </div>
@empty
    <div class="col-12"><div class="alert alert-info">No tienes prácticas asignadas.</div></div>
@endforelse
</div>
@endsection