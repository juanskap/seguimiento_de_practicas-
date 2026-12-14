@extends('layouts.app')
{{-- Preparación o revisión de un documento del informe. --}}
@section('title', ($reviewMode ? 'Revisar ' : 'Preparar ') . \App\Services\DocumentGenerationService::templates()[$type]['label'])
@section('content')
@php
    $canEditData = ! $reviewMode && in_array($record->status, ['borrador', 'observado'], true);
@endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1">{{ \App\Services\DocumentGenerationService::templates()[$type]['label'] }}</h1>
        <p class="text-muted mb-0">Práctica {{ $practice->code }} · {{ $practice->student->user->name }}</p>
    </div>
    <a href="{{ route('generated.index', $practice) }}" class="btn btn-outline-secondary btn-sm">Volver</a>
</div>

<div class="row g-3">
    <div class="col-md-8">
        {{-- Modo revisión del tutor académico. --}}
        @if ($reviewMode)
            <div class="card border-warning">
                <div class="card-header bg-warning text-dark"><h5 class="mb-0">Revisión del tutor académico</h5></div>
                <div class="card-body">
                    <p class="small text-muted">Revisa los datos que completó el estudiante. Si algo está incorrecto, devuélvelo con observaciones; si está correcto, da el visto bueno para que pase al coordinador.</p>

                    @if ($type === 'acta_compromiso')
                        <div class="alert alert-info small py-2">
                            <i class="bi bi-pen"></i> Esta acta requiere firma. Si los datos están correctos, devuélvela con observaciones indicando que puede firmarla y subir el escaneado; cuando suba la versión firmada, el paso se aprobará automáticamente.
                        </div>
                    @endif

                    @if (! empty($fields))
                        <dl class="row small mb-3">
                            @foreach ($fields as $key => $label)
                                <dt class="col-sm-4">{{ $label }}</dt>
                                <dd class="col-sm-8" style="white-space: pre-line;">{{ $defaults[$key] ?? '—' }}</dd>
                            @endforeach
                        </dl>
                    @else
                        <div class="alert alert-light small">Este documento se genera con los datos registrados del estudiante, la empresa y los avances aprobados.</div>
                    @endif

                    {{-- Formulario de revisión con observaciones. --}}
                    <form action="{{ route('generated.review', [$practice, $type]) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Observaciones</label>
                            <textarea class="form-control" name="observations" rows="3" placeholder="Escribe aquí los cambios o correcciones necesarias">{{ old('observations', $record->observations) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Texto a corregir</label>
                            <textarea class="form-control" name="flagged_text" rows="3" placeholder="Escribe el fragmento de texto que el estudiante debe modificar (ej: cambiar 'proyecto' por 'práctica')">{{ old('flagged_text', $record->flagged_text) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notas de formato</label>
                            <textarea class="form-control" name="annotations" rows="3" placeholder="Ej: Cambiar fuente a Arial, resaltar en amarillo, negrita, etc.">{{ old('annotations', $record->annotations) }}</textarea>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ $editorUrl }}" class="btn btn-outline-secondary"><i class="bi bi-eye"></i> Ver en línea</a>
                            <button class="btn btn-outline-danger" name="decision" value="observado"><i class="bi bi-arrow-return-left"></i> Devolver con observaciones</button>
                            <button class="btn btn-dark" name="decision" value="visto_bueno"><i class="bi bi-check-lg"></i> Dar visto bueno</button>
                        </div>
                    </form>
                </div>
            </div>
        @else
            {{-- Modo edición de los datos del documento. --}}
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Datos del documento</h5>
                    <span class="badge bg-secondary">{{ $record->statusLabel() }}</span>
                </div>
                <div class="card-body">
                    @if (! $canEditData)
                        <div class="alert alert-info small">Este documento está <strong>{{ strtolower($record->statusLabel()) }}</strong>. No se puede editar en este estado; usa la vista previa para consultarlo.</div>
                    @endif

                    @if ($canEditData && ! empty($fields))
                        {{-- Formulario de datos del documento. --}}
                        <form method="POST" action="{{ route('generated.save', [$practice, $type]) }}">
                            @csrf
                            @foreach ($fields as $key => $label)
                                <div class="mb-3">
                                    <label class="form-label">{{ $label }}</label>
                                    @if (in_array($key, ['conclusions', 'recommendations', 'suggestions', 'observations', 'activities', 'competencies', 'evaluation', 'supervision_dates', 'visits', 'annexes']))
                                        <textarea class="form-control" name="{{ $key }}" rows="4">{{ old($key, $defaults[$key] ?? '') }}</textarea>
                                        @if (in_array($key, ['activities', 'competencies', 'evaluation', 'supervision_dates', 'visits', 'annexes']))
                                            <small class="text-muted">Un elemento por línea.</small>
                                        @endif
                                    @else
                                        <input type="text" class="form-control" name="{{ $key }}" value="{{ old($key, $defaults[$key] ?? '') }}">
                                    @endif
                                </div>
                            @endforeach
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <button class="btn btn-outline-primary"><i class="bi bi-save"></i> Guardar borrador</button>
                            </div>
                        </form>

                        <form action="{{ route('generated.submit', [$practice, $type]) }}" method="POST" class="d-inline">
                            @csrf
                            @foreach ($fields as $key => $label)
                                <input type="hidden" name="{{ $key }}" value="{{ old($key, $defaults[$key] ?? '') }}">
                            @endforeach
                            <button class="btn btn-dark"><i class="bi bi-send"></i> Enviar a revisión</button>
                        </form>
                    @elseif ($canEditData)
                        <div class="alert alert-success">Este documento se genera directamente con la información registrada: estudiante, empresa, tutores y avances aprobados.</div>
                        <form action="{{ route('generated.submit', [$practice, $type]) }}" method="POST">
                            @csrf
                            <button class="btn btn-dark"><i class="bi bi-send"></i> Enviar a revisión</button>
                        </form>
                    @elseif (! empty($fields))
                        <dl class="row small mb-0">
                            @foreach ($fields as $key => $label)
                                <dt class="col-sm-4">{{ $label }}</dt>
                                <dd class="col-sm-8" style="white-space: pre-line;">{{ $defaults[$key] ?? '—' }}</dd>
                            @endforeach
                        </dl>
                    @else
                        <div class="alert alert-light small mb-0">Este documento se genera con los datos registrados del estudiante, la empresa y los avances aprobados.</div>
                    @endif

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <a href="{{ route('generated.preview', [$practice, $type]) }}" class="btn btn-outline-secondary"><i class="bi bi-eye"></i> Vista previa</a>
                        @if ($record->isApprovedForPrint())
                            <form action="{{ route('generated.download', [$practice, $type]) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="action" value="download">
                                <button class="btn btn-dark"><i class="bi bi-file-earmark-pdf"></i> Descargar PDF</button>
                            </form>
                            <form action="{{ route('generated.download', [$practice, $type]) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="action" value="word">
                                <button class="btn btn-outline-dark"><i class="bi bi-file-earmark-word"></i> Descargar Word</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Panel lateral con la información usada. --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Información usada</h5></div>
            <div class="card-body small">
                <p class="mb-2"><strong>Estudiante:</strong> {{ $practice->student->user->name }}</p>
                <p class="mb-2"><strong>Cédula:</strong> {{ $practice->student->document_number }}</p>
                <p class="mb-2"><strong>Carrera:</strong> {{ $practice->student->career ?: '—' }}</p>
                <p class="mb-2"><strong>Período:</strong> {{ $practice->student->period ?: '—' }}</p>
                <p class="mb-2"><strong>Empresa:</strong> {{ $practice->company->name }}</p>
                <p class="mb-2"><strong>Tutor académico:</strong> {{ $practice->academicTutor?->user?->name ?: '—' }}</p>
                <p class="mb-2"><strong>Tutor empresarial:</strong> {{ $practice->tutor?->displayName() ?: '—' }}</p>
                <p class="mb-2"><strong>Código:</strong> {{ $practice->practice_code ?: $practice->code }}</p>
                <hr>
                <p class="text-muted mb-0">Estado actual: <strong>{{ $record->statusLabel() }}</strong>.</p>
                @if ($record->observations)
                    <div class="alert alert-warning small mt-2 mb-0">{{ $record->observations }}</div>
                @endif
                @if ($record->flagged_text || $record->coordinator_observations)
                    <div class="alert alert-danger small mt-2 mb-0">
                        @if ($record->flagged_text)
                            <strong>Texto marcado:</strong> “{{ $record->flagged_text }}”<br>
                        @endif
                        @if ($record->coordinator_observations)
                            <strong>Coordinador:</strong> {{ $record->coordinator_observations }}
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
