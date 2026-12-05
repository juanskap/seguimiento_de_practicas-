@extends('layouts.app')
{{-- Configuración de los periodos referenciales de tercer y cuarto semestre (administración). --}}
@section('title', 'Periodos de prácticas')
@section('content')
<div class="row justify-content-center">
<div class="col-md-9">
    {{-- Aviso sobre el alcance de los periodos. --}}
    <div class="alert alert-info small">
        <i class="bi bi-info-circle"></i> Configura un rango para <strong>tercer semestre (96 h)</strong> y otro para <strong>cuarto semestre (144 h)</strong>. Son referenciales: no bloquean postulaciones, solo avisan cuando las fechas quedan fuera del semestre elegido por el estudiante.
    </div>

    {{-- Formularios de configuración por semestre. --}}
    @foreach (\App\Models\AcademicPeriod::SEMESTERS as $semester => $label)
        @php $item = $active->get($semester); @endphp
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $label }}</h5>
                @if ($item)
                    <span class="badge bg-success">Activo: {{ $item->dateRangeLabel() }}</span>
                @else
                    <span class="badge bg-secondary">Sin periodo activo</span>
                @endif
            </div>
            <div class="card-body">
                <form method="POST" action="{{ $item ? route('academic-periods.update', $item) : route('academic-periods.store') }}">
                    @csrf
                    @if ($item)
                        @method('PUT')
                    @endif
                    <input type="hidden" name="semester" value="{{ $semester }}">
                    <div class="mb-3">
                        <label class="form-label">Etiqueta del periodo</label>
                        <input type="text" class="form-control" name="label" maxlength="100"
                               value="{{ old('label', $item->label ?? ucfirst($semester) . ' 2026') }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Inicio del semestre</label>
                            <input type="date" class="form-control" name="start_date"
                                   value="{{ old('start_date', $item?->start_date?->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fin del semestre</label>
                            <input type="date" class="form-control" name="end_date"
                                   value="{{ old('end_date', $item?->end_date?->format('Y-m-d')) }}" required>
                        </div>
                    </div>
                    @if ($item)
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activo_{{ $semester }}" @checked($item->is_active)>
                            <label class="form-check-label" for="activo_{{ $semester }}">Mantener activo</label>
                        </div>
                    @endif
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-check-lg"></i> {{ $item ? 'Guardar cambios' : 'Configurar periodo' }}
                    </button>
                </form>
            </div>
        </div>
    @endforeach

    {{-- Tabla de periodos registrados. --}}
    <div class="card">
        <div class="card-header"><h5 class="mb-0">Periodos registrados</h5></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Semestre</th><th>Etiqueta</th><th>Rango</th><th>Estado</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($periods as $item)
                        <tr>
                            <td>{{ \App\Models\AcademicPeriod::SEMESTERS[$item->semester] ?? ucfirst((string) $item->semester) }}</td>
                            <td>{{ $item->label }}</td>
                            <td>{{ $item->dateRangeLabel() }}</td>
                            <td>
                                <span class="badge bg-{{ $item->is_active ? 'success' : 'secondary' }}">
                                    {{ $item->is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="text-end">
                                {{-- Acción para activar un periodo inactivo. --}}
                                @unless ($item->is_active)
                                    <form method="POST" action="{{ route('academic-periods.update', $item) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="semester" value="{{ $item->semester }}">
                                        <input type="hidden" name="label" value="{{ $item->label }}">
                                        <input type="hidden" name="start_date" value="{{ $item->start_date->format('Y-m-d') }}">
                                        <input type="hidden" name="end_date" value="{{ $item->end_date->format('Y-m-d') }}">
                                        <input type="hidden" name="is_active" value="1">
                                        <button class="btn btn-sm btn-outline-success">Activar</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
@endsection
