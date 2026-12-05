@extends('layouts.app')
{{-- Detalle de un certificado con datos, QR y descarga del PDF. --}}
@section('title', 'Certificado ' . $certificate->code)
@section('content')
<div class="row justify-content-center">
<div class="col-md-9">
    <div class="card">
        {{-- Encabezado con acciones de edición y descarga. --}}
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-award"></i> {{ $certificate->stageLabel() }} · {{ $certificate->hoursLabel() }}</h5>
            <div class="btn-group">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('certificates.edit', $certificate) }}" class="btn btn-light btn-sm"><i class="bi bi-pencil"></i> Editar datos</a>
                @endif
                <a href="{{ route('certificates.download', $certificate) }}" class="btn btn-light btn-sm"><i class="bi bi-download"></i> Descargar PDF</a>
            </div>
        </div>
        <div class="card-body">
            {{-- Datos del certificado. --}}
            <dl class="row mb-0">
                <dt class="col-sm-4">Código de verificación</dt><dd class="col-sm-8"><strong>{{ $certificate->code }}</strong></dd>
                <dt class="col-sm-4">Estudiante</dt><dd class="col-sm-8">{{ $certificate->student_name }} ({{ $certificate->student_document }})</dd>
                <dt class="col-sm-4">Carrera</dt><dd class="col-sm-8">{{ $certificate->career }}</dd>
                <dt class="col-sm-4">Empresa</dt><dd class="col-sm-8">{{ $certificate->company_name }}</dd>
                <dt class="col-sm-4">Puesto</dt><dd class="col-sm-8">{{ $certificate->position }}</dd>
                <dt class="col-sm-4">Periodo</dt><dd class="col-sm-8">{{ $certificate->start_date?->format('d/m/Y') }} al {{ $certificate->end_date?->format('d/m/Y') }}</dd>
                <dt class="col-sm-4">Horas</dt><dd class="col-sm-8">{{ $certificate->hoursLabel() }}</dd>
                <dt class="col-sm-4">Tutor académico</dt><dd class="col-sm-8">{{ $certificate->academic_tutor_name }}</dd>
                <dt class="col-sm-4">Tutor empresarial</dt><dd class="col-sm-8">{{ $certificate->company_tutor_name }}</dd>
                <dt class="col-sm-4">Fecha de emisión</dt><dd class="col-sm-8">{{ $certificate->issued_at->format('d/m/Y') }}</dd>
                <dt class="col-sm-4">Instituto</dt><dd class="col-sm-8">{{ $certificate->institute_name }}</dd>
            </dl>
            <hr>
            {{-- QR y enlace de verificación pública. --}}
            <div class="row align-items-center">
                <div class="col-md-4 text-center">
                    <img src="{{ \Illuminate\Support\Facades\Storage::url("certificates/{$certificate->code}.png") }}" alt="QR de verificación" class="img-fluid" style="max-width: 180px;">
                </div>
                <div class="col-md-8">
                    <h6>Verificación pública</h6>
                    <p class="small text-muted mb-2">Cualquier persona puede escanear el QR o abrir este enlace para comprobar la autenticidad y descargar el certificado de {{ $certificate->hoursLabel() }}.</p>
                    <a href="{{ route('certificates.verify', $certificate->code) }}" target="_blank" class="btn btn-outline-primary btn-sm">{{ route('certificates.verify', $certificate->code) }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
