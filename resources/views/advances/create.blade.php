@extends('layouts.app')
{{-- Registro de un avance de horas para una práctica (estudiante o administración). --}}
@section('title', 'Registrar avance')
@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
    {{-- Tarjeta con el formulario de avance. --}}
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Registrar avance · {{ $stage->label() }}</h5>
            <small class="text-muted">Práctica {{ $practice->code }} · Faltan {{ $stage->pendingHours() }} horas</small>
        </div>
        <div class="card-body">
            {{-- Indicaciones para registrar las horas. --}}
            <div class="alert alert-info small py-2">
                <i class="bi bi-info-circle"></i> Registra solo la actividad, la fecha y las horas de ingreso y salida.
                Las horas se calculan automáticamente y el avance queda registrado para la bitácora; la firma y revisión se hacen después en el documento completo.
                <br>Si tu jornada es de <strong>8:00 a 12:00</strong> y de <strong>14:00 a 18:00</strong>, registra <strong>dos avances con la misma fecha</strong>: uno por la mañana y otro por la tarde. Así se conserva el formato original de la bitácora.
                <br>También puedes registrar solo las horas realmente trabajadas; por ejemplo, de <strong>8:00 a 10:00</strong> serían <strong>2 h</strong>. El horario es referencial, no obligatorio.
            </div>
            {{-- Formulario con fecha, horario y actividad. --}}
            <form method="POST" action="{{ route('advances.store', [$practice, $stage]) }}">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha de la actividad</label>
                        <input type="date" class="form-control" name="date" value="{{ old('date', now()->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Hora de ingreso</label>
                        <input type="time" class="form-control" name="entry_time" id="entry_time" value="{{ old('entry_time') }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Hora de salida</label>
                        <input type="time" class="form-control" name="exit_time" id="exit_time" value="{{ old('exit_time') }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Actividad realizada</label>
                    <textarea class="form-control" name="activity" rows="4" required minlength="5">{{ old('activity') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Horas calculadas</label>
                    <input type="text" class="form-control" id="hours-display" readonly placeholder="Se calculan al ingresar las horas">
                </div>
                <button class="btn btn-primary">Guardar avance</button>
                <a href="{{ route('practices.show', $practice) }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
{{-- Cálculo automático de las horas trabajadas. --}}
@push('scripts')
<script>
function calculateHours() {
    const entry = document.getElementById('entry_time').value;
    const exit = document.getElementById('exit_time').value;
    const display = document.getElementById('hours-display');
    if (!entry || !exit) {
        display.value = '';
        return;
    }

    const [eh, em] = entry.split(':').map(Number);
    const [xh, xm] = exit.split(':').map(Number);
    const minutes = (xh * 60 + xm) - (eh * 60 + em);

    display.value = minutes > 0 ? (Math.round(minutes / 30) / 2).toFixed(1) + ' h' : 'La salida debe ser posterior al ingreso';
}
document.getElementById('entry_time').addEventListener('change', calculateHours);
document.getElementById('exit_time').addEventListener('change', calculateHours);
calculateHours();
</script>
@endpush
