@extends('layouts.app')
{{-- Emisión de un certificado al completar una fase de la práctica (administración). --}}
@section('title', 'Emitir certificado')
@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Certificado · {{ $stage->label() }} · {{ $practice->code }}</h5>
            <small class="text-muted">Los datos se toman del estudiante y se pueden editar después.</small>
        </div>
        <div class="card-body">
            {{-- Confirmación de horas completadas. --}}
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i> Etapa completada: {{ $stage->approvedHours() }} / {{ $stage->required_hours }} horas.
            </div>
            {{-- Formulario con los datos del certificado. --}}
            <form method="POST" action="{{ route('certificates.store', [$practice, $stage]) }}">
                @csrf
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label">Nombre del instituto</label>
                        <input type="text" class="form-control" name="institute_name" value="{{ old('institute_name', App\Services\CertificateService::INSTITUTE_NAME) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Horas</label>
                        <input type="text" class="form-control" value="{{ $stage->required_hours }} horas" disabled>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Texto del certificado</label>
                    <textarea class="form-control" name="institute_text" rows="3">{{ old('institute_text', App\Services\CertificateService::INSTITUTE_TEXT) }}</textarea>
                </div>
                {{-- Aviso sobre el código, QR y PDF generados. --}}
                <div class="alert alert-info small">
                    Se generará un código único, un QR y un PDF. El QR apuntará a una página pública donde se podrá verificar y descargar este certificado de {{ $stage->required_hours }} horas.
                </div>
                {{-- Botones para generar el certificado o cancelar. --}}
                <button class="btn btn-dark"><i class="bi bi-award"></i> Generar certificado</button>
                <a href="{{ route('practices.show', $practice) }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
