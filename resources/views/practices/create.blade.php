@extends('layouts.app')
{{-- Formulario de postulación de prácticas para estudiantes. --}}
@section('title', 'Nueva postulación')
@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
    <div class="card">
        <div class="card-header"><h5 class="mb-0">Postulación de prácticas</h5></div>
        <div class="card-body">
            {{-- Indicaciones sobre las horas por semestre. --}}
            <div class="alert alert-primary small py-2">
                <i class="bi bi-calendar-range"></i> Cada postulación es independiente:
                <strong>Tercer semestre = 96 h</strong> y <strong>Cuarto semestre = 144 h</strong>.
                Elige el semestre que cursas y pon las fechas en que realizas la práctica.
            </div>

            {{-- Periodos referenciales configurados. --}}
            @foreach ($activePeriods as $item)
                <div class="alert alert-secondary small py-2">
                    <strong>{{ $item->semesterLabel() }}:</strong> {{ $item->dateRangeLabel() }}.
                    Es solo referencia: si tus fechas salen de este rango, la postulación se registrará igual con un aviso.
                </div>
            @endforeach

            @if ($activePeriods->isEmpty())
                <div class="alert alert-warning small py-2">
                    El coordinador aún no ha configurado los periodos de referencia. Puedes postular igualmente.
                </div>
            @endif

            @if ($companies->isEmpty())
                <div class="alert alert-warning">No hay empresas con convenio firmado y cupo disponible. Comunícate con el coordinador de prácticas.</div>
            @else
                <div class="alert alert-info small py-2">
                    <i class="bi bi-info-circle"></i> Solo se muestran empresas activas, con convenio firmado y con cupo disponible. Un estudiante ocupa un solo cupo aunque tenga las dos postulaciones.
                </div>
            @endif

            {{-- Formulario de postulación. --}}
            <form method="POST" action="{{ route('practices.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Semestre en el que realizas la práctica</label>
                    <select class="form-select" name="semester" id="semester" required>
                        <option value="">Seleccione un semestre</option>
                        @foreach (\App\Models\Practice::SEMESTER_LABELS as $value => $label)
                            <option value="{{ $value }}" {{ old('semester') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Empresa</label>
                    <select class="form-select" name="company_id" required>
                        <option value="">Seleccione una empresa</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }} · cupo {{ $company->occupiedSlots() }}/{{ $company->capacity }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Puesto / área de práctica</label>
                    <input type="text" class="form-control" name="position" value="{{ old('position') }}" placeholder="Ej. Desarrollo de software" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha de inicio</label>
                        <input type="date" class="form-control" name="start_date" value="{{ old('start_date') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha final</label>
                        <input type="date" class="form-control" name="end_date" value="{{ old('end_date') }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Observaciones (opcional)</label>
                    <textarea class="form-control" name="notes" rows="3">{{ old('notes') }}</textarea>
                </div>
                {{-- Aviso de horas según el semestre y botones. --}}
                <div class="alert alert-info small">
                    <i class="bi bi-info-circle"></i> Esta postulación corresponde a <strong id="hours-help">{{ old('semester') === 'cuarto' ? '144 horas' : '96 horas' }}</strong>. Al completar ese número de horas y aprobar la impresión se emitirá tu certificado.
                </div>
                <button type="submit" class="btn btn-primary">Enviar postulación</button>
                <a href="{{ route('practices.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
</div>
{{-- Actualización dinámica del texto de horas. --}}
@push('scripts')
<script>
    const semesterSelect = document.getElementById('semester');
    const hoursHelp = document.getElementById('hours-help');
    if (semesterSelect && hoursHelp) {
        semesterSelect.addEventListener('change', function () {
            hoursHelp.textContent = this.value === 'cuarto' ? '144 horas' : '96 horas';
        });
    }
</script>
@endpush
@endsection
