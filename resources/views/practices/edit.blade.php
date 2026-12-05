@extends('layouts.app')
{{-- Edición de los datos de una práctica (administración). --}}
@section('title', 'Editar práctica')
@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
    <div class="card">
        <div class="card-header"><h5 class="mb-0">Editar práctica {{ $practice->code }}</h5></div>
        <div class="card-body">
            {{-- Formulario de edición. --}}
            <form method="POST" action="{{ route('practices.update', $practice) }}">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Empresa</label>
                        <select class="form-select" name="company_id" required>
                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}" {{ old('company_id', $practice->company_id) == $company->id ? 'selected' : '' }}>{{ $company->name }} · cupo {{ $company->occupiedSlots($practice->id) }}/{{ $company->capacity }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tutor / supervisor empresarial</label>
                        <select class="form-select" name="tutor_id">
                            <option value="">Sin asignar</option>
                            @foreach ($companyTutors as $tutor)
                                <option value="{{ $tutor->id }}" {{ old('tutor_id', $practice->tutor_id) == $tutor->id ? 'selected' : '' }}>{{ $tutor->displayName() }} · {{ $tutor->company->name ?? '—' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tutor académico del instituto</label>
                        <select class="form-select" name="academic_tutor_id">
                            <option value="">Sin asignar</option>
                            @foreach ($academicTutors as $tutor)
                                <option value="{{ $tutor->id }}" {{ old('academic_tutor_id', $practice->academic_tutor_id) == $tutor->id ? 'selected' : '' }}>{{ $tutor->user->name }}{{ $tutor->position ? ' · ' . $tutor->position : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Código de la práctica (ej. CPP-OS-DS-2026-024)</label>
                        <input type="text" class="form-control" name="practice_code" value="{{ old('practice_code', $practice->practice_code) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Semestre de la postulación</label>
                        <input class="form-control" value="{{ $practice->semesterLabel() }}" disabled>
                        <div class="form-text">No se cambia después de postular. Las fechas sí se pueden ajustar.</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Puesto / área</label>
                        <input type="text" class="form-control" name="position" value="{{ old('position', $practice->position) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Estado</label>
                        <select class="form-select" name="status">
                            @foreach (['postulada','aprobada','en_curso','completada','rechazada'] as $status)
                                <option value="{{ $status }}" {{ old('status', $practice->status) === $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha de inicio</label>
                        <input type="date" class="form-control" name="start_date" value="{{ old('start_date', $practice->start_date->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha final</label>
                        <input type="date" class="form-control" name="end_date" value="{{ old('end_date', $practice->end_date->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea class="form-control" name="notes" rows="3">{{ old('notes', $practice->notes) }}</textarea>
                    </div>
                    {{-- Datos adicionales para los documentos del informe. --}}
                    <div class="col-12"><hr><h6 class="text-muted">Datos para los documentos del informe</h6></div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Hora de entrada</label>
                        <input type="time" class="form-control" name="schedule_entry" value="{{ old('schedule_entry', $practice->schedule_entry) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Hora de salida</label>
                        <input type="time" class="form-control" name="schedule_exit" value="{{ old('schedule_exit', $practice->schedule_exit) }}">
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">Responsable de prácticas del instituto</label>
                        <input type="text" class="form-control" name="responsible_name" value="{{ old('responsible_name', $practice->responsible_name ?? config('institute.responsible')) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Conclusiones (informe del estudiante)</label>
                        <textarea class="form-control" name="conclusions" rows="4">{{ old('conclusions', $practice->conclusions) }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Recomendaciones (informe del estudiante)</label>
                        <textarea class="form-control" name="recommendations" rows="4">{{ old('recommendations', $practice->recommendations) }}</textarea>
                    </div>
                </div>
                {{-- Botones para guardar o cancelar. --}}
                <button class="btn btn-primary">Guardar cambios</button>
                <a href="{{ route('practices.show', $practice) }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
