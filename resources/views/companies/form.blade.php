@extends('layouts.app')
{{-- Formulario compartido para crear o editar una empresa. --}}
@section('title', isset($company) ? 'Editar empresa' : 'Nueva empresa')
@section('content')
<div class="row justify-content-center">
<div class="col-md-7">
    <div class="card">
        <div class="card-header"><h5 class="mb-0">{{ isset($company) ? 'Editar empresa' : 'Nueva empresa' }}</h5></div>
        <div class="card-body">
            <form method="POST" action="{{ isset($company) ? route('companies.update', $company) : route('companies.store') }}">
                @csrf
                @if (isset($company)) @method('PUT') @endif
                {{-- Datos generales de la empresa. --}}
                <div class="mb-3"><label class="form-label">Nombre</label><input type="text" class="form-control" name="name" value="{{ old('name', $company->name ?? '') }}" required></div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">RUC</label><input type="text" class="form-control" name="ruc" value="{{ old('ruc', $company->ruc ?? '') }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Teléfono</label><input type="text" class="form-control" name="phone" value="{{ old('phone', $company->phone ?? '') }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Correo</label><input type="email" class="form-control" name="email" value="{{ old('email', $company->email ?? '') }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Sitio web</label><input type="text" class="form-control" name="website" value="{{ old('website', $company->website ?? '') }}"></div>
                </div>
                <div class="mb-3"><label class="form-label">Dirección</label><textarea class="form-control" name="address" rows="2">{{ old('address', $company->address ?? '') }}</textarea></div>
                {{-- Ubicación y actividad económica. --}}
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Cantón</label><input type="text" class="form-control" name="canton" value="{{ old('canton', $company->canton ?? '') }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Provincia</label><input type="text" class="form-control" name="province" value="{{ old('province', $company->province ?? '') }}"></div>
                </div>
                <div class="mb-3"><label class="form-label">Actividad económica</label><textarea class="form-control" name="economic_activity" rows="2">{{ old('economic_activity', $company->economic_activity ?? '') }}</textarea></div>
                <div class="mb-3"><label class="form-label">Representante legal / gerente</label><input type="text" class="form-control" name="legal_representative" value="{{ old('legal_representative', $company->legal_representative ?? '') }}"></div>
                {{-- Cupo máximo de estudiantes. --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cupo máximo de estudiantes</label>
                        <input type="number" class="form-control" name="capacity" min="1" max="3" value="{{ old('capacity', $company->capacity ?? 3) }}" required>
                        <div class="form-text">Máximo 3 estudiantes simultáneos por empresa. Se libera cuando la práctica se completa o se rechaza.</div>
                    </div>
                </div>

                <hr>
                {{-- Supervisor o tutor empresarial. --}}
                <h6 class="text-muted">Supervisor / tutor empresarial</h6>
                <p class="text-muted small">Se declara aquí al registrarse la empresa del convenio. No tiene cuenta de acceso; sus datos se usan en los documentos y certificados.</p>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Apellidos y nombres</label><input type="text" class="form-control" name="supervisor_name" value="{{ old('supervisor_name', $company->supervisor?->name ?? '') }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Cédula</label><input type="text" class="form-control" name="supervisor_document" value="{{ old('supervisor_document', $company->supervisor?->document_number ?? '') }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Cargo</label><input type="text" class="form-control" name="supervisor_position" value="{{ old('supervisor_position', $company->supervisor?->position ?? '') }}" placeholder="Ej. Jefe de proyectos"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Correo</label><input type="email" class="form-control" name="supervisor_email" value="{{ old('supervisor_email', $company->supervisor?->email ?? '') }}"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Teléfono</label><input type="text" class="form-control" name="supervisor_phone" value="{{ old('supervisor_phone', $company->supervisor?->phone ?? '') }}"></div>
                </div>

                <hr>
                {{-- Convenio de prácticas. --}}
                <h6 class="text-muted">Convenio de prácticas</h6>
                <div class="mb-3">
                    <label class="form-label">Estado del convenio</label>
                    <select class="form-select" name="agreement_status" required>
                        @foreach (['firmado' => 'Convenio firmado', 'en_proceso' => 'Convenio en proceso', 'sin_convenio' => 'Sin convenio'] as $value => $label)
                            <option value="{{ $value }}" {{ old('agreement_status', $company->agreement_status ?? 'sin_convenio') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <div class="form-text">Solo las empresas con convenio firmado podrán usarse en postulaciones y asignaciones.</div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Número de convenio</label><input type="text" class="form-control" name="agreement_number" value="{{ old('agreement_number', $company->agreement_number ?? '') }}" placeholder="Ej. CONV-2026-001"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Fecha de firma</label><input type="date" class="form-control" name="agreement_date" value="{{ old('agreement_date', ($company->agreement_date ?? null)?->format('Y-m-d') ?? '') }}"></div>
                </div>
                <div class="mb-3"><label class="form-label">Observaciones del convenio</label><textarea class="form-control" name="agreement_notes" rows="2">{{ old('agreement_notes', $company->agreement_notes ?? '') }}</textarea></div>

                {{-- Estado activo y acciones del formulario. --}}
                <div class="mb-3 form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $company->is_active ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Empresa activa</label>
                </div>
                <button class="btn btn-primary">Guardar</button>
                <a href="{{ route('companies.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
