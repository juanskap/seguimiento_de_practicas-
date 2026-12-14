@extends('layouts.app')
{{-- Listado de documentos del informe con su estado y acciones. --}}
@section('title', 'Documentos del informe')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1">Documentos del informe de prácticas</h1>
        <p class="text-muted mb-0">Práctica {{ $practice->code }} · {{ $practice->student->user->name }}</p>
    </div>
    <a href="{{ route('practices.show', $practice) }}" class="btn btn-outline-secondary btn-sm">Volver a la práctica</a>
</div>

{{-- Explicación del flujo de documentos. --}}
<div class="alert alert-info small">
    <i class="bi bi-info-circle"></i> Los 10 formatos son los documentos Word originales. El estudiante los edita en línea con ONLYOFFICE, sin cambiar el diseño, y luego los envía al tutor académico. El informe sigue los 16 pasos en orden: solo el paso actual está habilitado. La carátula se identifica como <strong>0.1</strong> y es complementaria.
</div>

{{-- Aviso de impresión aprobada. --}}
@if ($practice->print_approved_at)
    <div class="alert alert-success">
        <i class="bi bi-check-circle"></i> <strong>Impresión aprobada.</strong>
        El coordinador dio el paso el {{ $practice->print_approved_at->format('d/m/Y H:i') }}. Ya se pueden descargar los documentos y los certificados de las fases completadas.
    </div>
@endif

{{-- Control del coordinador y aprobación de impresión. --}}
@if (auth()->user()->isAdmin())
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <strong>Control del coordinador</strong>
                    <div class="small text-muted">
                        Documentos con visto bueno:
                        {{ $practice->generatedDocuments()->whereIn('status', ['visto_bueno', 'aprobado_impresion'])->count() }}/{{ count($templates) }}
                        · Checklist: {{ $practice->requirements()->where('status', 'cumple')->count() }}/{{ $practice->requirements()->count() }}
                    </div>
                </div>
                @if (! $practice->print_approved_at && $ready)
                    <form action="{{ route('generated.approvePrint', $practice) }}" method="POST">
                        @csrf
                        <button class="btn btn-dark btn-sm"><i class="bi bi-printer"></i> Aprobar impresión y generar certificados</button>
                    </form>
                @endif
            </div>
            @if (! $practice->print_approved_at && ! $ready)
                <div class="alert alert-warning small mb-0 mt-2">
                    Aún no se puede aprobar: los 10 documentos deben tener visto bueno del tutor académico y el checklist debe estar completo.
                </div>
            @endif
        </div>
    </div>
@endif

{{-- Tarjetas de cada documento generado. --}}
<div class="row g-3">
    @foreach ($templates as $type => $template)
        @php
            $record = $records[$type] ?? null;
            $stepKey = \App\Models\PracticeRequirement::keyForTemplate($type);
            $stepNumber = $type === 'caratula'
                ? '0.1'
                : ($stepKey ? \App\Models\PracticeRequirement::stepNumber($stepKey) : null);
            $isStep = $stepKey !== null;
            $isCurrentStep = $isStep && $currentRequirement?->key === $stepKey;
            $isLocked = $isStep && ! $isCurrentStep && ! auth()->user()->isAdmin();
            $canEdit = auth()->user()->isAdmin()
                || (auth()->user()->isStudent() && $practice->student_id === auth()->user()->student?->id);
            $isAssignedTutor = auth()->user()->isAcademicTutor()
                && $practice->academic_tutor_id === auth()->user()->tutor?->id;
            $canReview = $isAssignedTutor && $record?->status === 'en_revision';
            $canViewOnline = $isAssignedTutor || $canEdit;
        @endphp
        <div class="col-md-6 col-lg-4" id="{{ $type }}">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <h5 class="card-title h6 mb-0"><i class="bi bi-file-earmark-text"></i> {{ $template['label'] }}</h5>
                        <span class="badge bg-{{ $record?->status === 'aprobado_impresion' ? 'success' : ($record?->status === 'visto_bueno' ? 'primary' : ($record?->status === 'observado' ? 'danger' : ($record?->status === 'en_revision' ? 'warning' : 'secondary'))) }}">
                            {{ $record?->statusLabel() ?? 'Borrador' }}
                        </span>
                        @if ($stepNumber)
                            <span class="badge bg-light text-dark border">Paso {{ $stepNumber }}</span>
                        @endif
                        @if ($isLocked)
                            <span class="badge bg-secondary"><i class="bi bi-lock"></i> Bloqueado</span>
                        @elseif ($isCurrentStep)
                            <span class="badge bg-primary">Paso actual</span>
                        @endif
                    </div>
                    <p class="card-text small text-muted flex-grow-1 mt-2">
                        @if ($type === 'bitacora')
                            {{ $practice->stages->flatMap->advances->where('status', 'aprobado')->count() }} avances aprobados.
                        @elseif ($type === 'checklist')
                            {{ $practice->requirements()->where('status', 'cumple')->count() }} de {{ $practice->requirements()->count() }} requisitos cumplidos.
                        @else
                            Se completa con los datos de la práctica y del estudiante.
                        @endif
                    </p>

                    {{-- Observaciones del tutor. --}}
                    @if ($record?->observations)
                        <div class="alert alert-warning small py-2 mb-2">
                            <strong>Observaciones del tutor:</strong><br>{{ $record->observations }}
                        </div>
                    @endif

                    {{-- Carga de la versión firmada. --}}
                    @if ($stepKey && \App\Models\PracticeRequirement::keyForTemplate($type) && $practice->requirements()->where('key', $stepKey)->first()?->requiresSignedScan())
                        @php $signatureRequirement = $practice->requirements()->where('key', $stepKey)->first(); @endphp
                        <div class="border rounded p-2 mb-2 bg-light">
                            <div class="small fw-bold mb-1"><i class="bi bi-pen"></i> Versión firmada</div>
                            @if ($record?->status === 'observado' && $canEdit && ! $isLocked)
                                <p class="small text-muted mb-2">
                                    El tutor devolvió el documento para que lo firmes. Sube la foto o el escaneado firmado y el paso se aprobará automáticamente.
                                </p>
                                <form action="{{ route('generated.uploadSigned', [$practice, $type]) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="file" class="form-control form-control-sm mb-2" name="file" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <button class="btn btn-sm btn-success w-100"><i class="bi bi-upload"></i> Subir documento firmado</button>
                                </form>
                            @elseif ($signatureRequirement->document)
                                <a href="{{ route('documents.download', $signatureRequirement->document) }}" target="_blank" class="small text-decoration-none">
                                    <i class="bi bi-paperclip"></i> Ver documento firmado
                                </a>
                            @else
                                <span class="small text-muted">Se habilita cuando el tutor devuelva el documento con observaciones.</span>
                            @endif
                        </div>
                    @endif

                    @if ($record?->flagged_text || $record?->coordinator_observations)
                        <div class="alert alert-danger small py-2 mb-2">
                            @if ($record->flagged_text)
                                <strong>Texto marcado por el coordinador:</strong>
                                <span class="fst-italic">“{{ $record->flagged_text }}”</span><br>
                            @endif
                            @if ($record->coordinator_observations)
                                <strong>Observación del coordinador:</strong><br>{{ $record->coordinator_observations }}
                            @endif
                        </div>
                    @endif

                    {{-- Acciones disponibles según el estado y el rol. --}}
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <a href="{{ route('generated.preview', [$practice, $type]) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> Vista previa
                        </a>

                        @if ($record?->isApprovedForPrint())
                            <form action="{{ route('generated.download', [$practice, $type]) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="action" value="download">
                                <button class="btn btn-sm btn-dark"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
                            </form>
                            <form action="{{ route('generated.download', [$practice, $type]) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="action" value="word">
                                <button class="btn btn-sm btn-outline-dark"><i class="bi bi-file-earmark-word"></i> Word</button>
                            </form>
                        @endif

                        @if ($canEdit && ! $isLocked && ! $record?->isApprovedForPrint() && in_array($record?->status, ['borrador', 'observado'], true))
                            <a href="{{ route('generated.editor', [$practice, $type]) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i> Editar en línea
                            </a>
                            <form action="{{ route('generated.submit', [$practice, $type]) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-primary"><i class="bi bi-send"></i> Enviar a revisión</button>
                            </form>
                        @endif

                        @php
// Verificar si el tutor actual está asignado a esta práctica.
// Usamos la relación a través de la tabla tutors (id=2 para el usuario tutor).
$tutorAcademicoId = auth()->user()->tutor?->id;
$practiceTutorId = $practice->academic_tutor_id;
$isMyPractice = !is_null($practiceTutorId) && $practiceTutorId == $tutorAcademicoId;
@endphp
@if ($isMyPractice)
                            <a href="{{ route('generated.editor', [$practice, $type]) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i> Ver en línea
                            </a>
                        @endif

                        @if ($canReview && ! $isLocked)
                            <a href="{{ route('generated.form', [$practice, $type]) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-check2-square"></i> Revisar
                            </a>
                        @endif
                    </div>

                    {{-- Formulario de observaciones del coordinador. --}}
                    @if (auth()->user()->isAdmin() && ! $practice->print_approved_at && $record?->status === 'visto_bueno' && ! $record?->isApprovedForPrint())
                        <form action="{{ route('generated.observe', [$practice, $type]) }}" method="POST" class="border rounded p-2 mt-3">
                            @csrf
                            <label class="small fw-bold">Observación del coordinador</label>
                            <input type="text" class="form-control form-control-sm mb-2" name="flagged_text" placeholder="Texto exacto a corregir (opcional)">
                            <textarea class="form-control form-control-sm mb-2" name="coordinator_observations" rows="2" placeholder="Escribe aquí la observación para el estudiante o el tutor"></textarea>
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn btn-sm btn-outline-danger" name="decision" value="return"><i class="bi bi-arrow-return-left"></i> Devolver a corregir</button>
                                <button class="btn btn-sm btn-outline-secondary" name="decision" value="keep"><i class="bi bi-pencil-square"></i> Solo guardar observación</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
