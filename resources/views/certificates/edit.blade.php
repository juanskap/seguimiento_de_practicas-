@extends('layouts.app')
{{-- Edición de los datos de un certificado emitido (administración). --}}
@section('title', 'Editar certificado')
@section('content')
<div class="row justify-content-center">
<div class="col-md-9">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Editar certificado · {{ $certificate->code }}</h5>
            <span class="badge bg-dark">{{ $certificate->stageLabel() }} · {{ $certificate->hoursLabel() }}</span>
        </div>
        <div class="card-body">
            <p class="small text-muted">Completa la información con los datos definitivos de cada estudiante. Al guardar se regeneran el QR y el PDF.</p>
            {{-- Formulario con los datos editables del certificado. --}}
            <form method="POST" action="{{ route('certificates.update', $certificate) }}">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-8 mb-3"><label class="form-label">Nombre del instituto</label><input type="text" class="form-control" name="institute_name" value="{{ old('institute_name', $certificate->institute_name) }}" required></div>
                    <div class="col-md-4 mb-3"><label class="form-label">Código</label><input type="text" class="form-control" value="{{ $certificate->code }}" disabled></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Nombre del estudiante</label><input type="text" class="form-control" name="student_name" value="{{ old('student_name', $certificate->student_name) }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Documento de identidad</label><input type="text" class="form-control" name="student_document" value="{{ old('student_document', $certificate->student_document) }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Carrera</label><input type="text" class="form-control" name="career" value="{{ old('career', $certificate->career) }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Empresa</label><input type="text" class="form-control" name="company_name" value="{{ old('company_name', $certificate->company_name) }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Puesto / área</label><input type="text" class="form-control" name="position" value="{{ old('position', $certificate->position) }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Horas</label><input type="text" class="form-control" value="{{ $certificate->hoursLabel() }}" disabled></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Fecha de inicio</label><input type="date" class="form-control" name="start_date" value="{{ old('start_date', $certificate->start_date?->format('Y-m-d')) }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Fecha de fin</label><input type="date" class="form-control" name="end_date" value="{{ old('end_date', $certificate->end_date?->format('Y-m-d')) }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Tutor académico</label><input type="text" class="form-control" name="academic_tutor_name" value="{{ old('academic_tutor_name', $certificate->academic_tutor_name) }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Tutor / supervisor empresarial</label><input type="text" class="form-control" name="company_tutor_name" value="{{ old('company_tutor_name', $certificate->company_tutor_name) }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Quien emite</label><input type="text" class="form-control" name="issuer_name" value="{{ old('issuer_name', $certificate->issuer_name) }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Cargo de quien emite</label><input type="text" class="form-control" name="issuer_position" value="{{ old('issuer_position', $certificate->issuer_position) }}"></div>
                    <div class="col-12 mb-3"><label class="form-label">Texto del certificado</label><textarea class="form-control" name="institute_text" rows="3">{{ old('institute_text', $certificate->institute_text) }}</textarea></div>
                </div>
                {{-- Botones para guardar y regenerar o cancelar. --}}
                <button class="btn btn-primary">Guardar y regenerar PDF</button>
                <a href="{{ route('certificates.show', $certificate) }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
