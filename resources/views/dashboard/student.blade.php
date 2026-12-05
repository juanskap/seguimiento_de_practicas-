@extends('layouts.app')
{{-- Panel del estudiante con su práctica, avances y postulaciones. --}}
@section('title', 'Mi panel')

@section('content')
<h1 class="h3 mb-4"><i class="bi bi-speedometer2 text-primary me-2"></i> Hola, {{ auth()->user()->name }}</h1>

{{-- Código de estudiante y datos básicos. --}}
@if ($student)
    <div class="card border-primary mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="text-muted small"><i class="bi bi-person-vcard me-1"></i> Tu código de estudiante</div>
                <div class="fs-4 fw-bold text-primary">{{ $student->student_code }}</div>
                <div class="small text-muted">
                    Cédula: {{ $student->document_number }}
                    @if ($student->career)
                        · {{ $student->career }}
                    @endif
                </div>
            </div>
            <span class="badge bg-light text-dark border">Asignado automáticamente</span>
        </div>
    </div>
@else
    <div class="alert alert-warning">Tu perfil de estudiante no está completo.</div>
@endif

{{-- Práctica actual y progreso de horas. --}}
@if ($current)
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Mi práctica actual · {{ $current->code }} @if ($current->semester)({{ $current->semesterLabel() }})@endif</h5>
            <a href="{{ route('practices.show', $current) }}" class="btn btn-sm btn-primary">Ver detalle</a>
        </div>
        <div class="card-body">
            <p class="mb-2"><strong>Empresa:</strong> {{ $current->company->name }} · <strong>Puesto:</strong> {{ $current->position }}</p>
            <p class="mb-2"><strong>Periodo:</strong> {{ $current->start_date->format('d/m/Y') }} al {{ $current->end_date->format('d/m/Y') }}</p>
            <div class="progress" style="height: 25px;">
                <div class="progress-bar" role="progressbar" style="width: {{ $current->progressPercent() }}%">
                    {{ $current->approvedHours() }} / {{ $current->requiredHours() }} horas ({{ $current->progressPercent() }}%)
                </div>
            </div>
        </div>
    </div>
@else
    <div class="alert alert-info">
        Aún no tienes una práctica en curso.
        <a href="{{ route('practices.create') }}" class="btn btn-sm btn-primary ms-2">Postularme</a>
    </div>
@endif

{{-- Proceso del informe y documentos del estudiante. --}}
@if ($reportPractice)
    @php
        $approvedSteps = $reportSteps->where('status', 'Aprobado')->count();
        $totalSteps = $reportSteps->count();
        $currentStep = $reportSteps->firstWhere('unlocked', true);
    @endphp
    {{-- Resumen de pasos aprobados y paso actual. --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0">Proceso del informe · {{ $reportPractice->code }}</h5>
            <span class="badge bg-primary">{{ $approvedSteps }} / {{ $totalSteps }} pasos aprobados</span>
        </div>
        <div class="card-body">
            <div class="progress mb-3" style="height: 22px;">
                <div class="progress-bar" role="progressbar" style="width: {{ $totalSteps ? round($approvedSteps / $totalSteps * 100) : 0 }}%">
                    {{ $totalSteps ? round($approvedSteps / $totalSteps * 100) : 0 }}%
                </div>
            </div>
            <p class="small text-muted mb-2">
                La carátula se muestra como <strong>0.1</strong> y es un documento complementario; la numeración de los 16 pasos exigibles empieza en <strong>1</strong>.
            </p>
            @if ($currentStep)
                <div class="alert alert-primary small py-2">
                    <i class="bi bi-arrow-right-circle"></i>
                    <strong>Paso {{ $currentStep['number'] }}:</strong> {{ $currentStep['label'] }}.
                    @if ($currentStep['document_status'])
                        Estado del documento: {{ $currentStep['document_status'] }}.
                    @endif
                    Los demás pasos se habilitan cuando el tutor académico apruebe este.
                    @if ($currentStep['requirement']->requiresUpload())
                        <div class="mt-2 pt-2 border-top">
                            @if ($currentStep['requirement']->document)
                                <span class="badge bg-success mb-2"><i class="bi bi-paperclip"></i> Archivo cargado: {{ $currentStep['requirement']->document->file_name }}</span>
                                <a href="{{ route('documents.download', $currentStep['requirement']->document) }}" target="_blank" class="btn btn-sm btn-outline-secondary mb-2">Ver archivo</a>
                            @endif
                            {{-- Formulario para subir el documento del paso actual. --}}
                            <form action="{{ route('documents.store', $reportPractice) }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2 flex-wrap align-items-center">
                                @csrf
                                <input type="hidden" name="type" value="{{ $currentStep['requirement']->key }}">
                                <input type="hidden" name="title" value="{{ $currentStep['requirement']->label }}">
                                <input type="file" class="form-control form-control-sm" name="file" required style="width: auto; max-width: 260px;">
                                <button class="btn btn-sm btn-primary"><i class="bi bi-upload"></i> Subir documento</button>
                            </form>
                            <small class="text-muted d-block mt-1">Formatos: PDF, JPG, PNG, DOC o DOCX · máximo 5 MB. Puedes reemplazar el archivo las veces que necesites.</small>
                        </div>
                    @endif
                    {{-- Carga de documentos que requieren firma. --}}
                    @if ($currentStep['requirement']->requiresSignedScan())
                        @php $signedRecord = $reportPractice->generatedDocuments()->where('type', $currentStep['requirement']->templateType())->first(); @endphp
                        <div class="mt-2 pt-2 border-top">
                            @if ($signedRecord?->status === 'observado')
                                <p class="small mb-2">
                                    <i class="bi bi-pen"></i> El tutor devolvió el documento para que lo firmes. Sube la foto o el escaneado firmado y el paso se aprobará automáticamente.
                                </p>
                                <form action="{{ route('generated.uploadSigned', [$reportPractice, $currentStep['requirement']->templateType()]) }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2 flex-wrap align-items-center">
                                    @csrf
                                    <input type="file" class="form-control form-control-sm" name="file" accept=".pdf,.jpg,.jpeg,.png" required style="width: auto; max-width: 260px;">
                                    <button class="btn btn-sm btn-success"><i class="bi bi-upload"></i> Subir firmado</button>
                                </form>
                                <small class="text-muted d-block mt-1">Formatos: PDF, JPG o PNG · máximo 5 MB.</small>
                            @else
                                <span class="small text-muted"><i class="bi bi-pen"></i> Este documento requiere firma: el tutor lo devolverá con observaciones para que subas la versión firmada.</span>
                            @endif
                        </div>
                    @endif
                </div>
            @else
                <div class="alert alert-success small py-2 mb-0">
                    <i class="bi bi-check-circle"></i> Los 16 pasos del informe fueron aprobados.
                </div>
            @endif
            {{-- Tabla de pasos y documentos del informe. --}}
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px;">N.º</th>
                            <th>Documento / requisito</th>
                            <th style="width: 130px;">Origen</th>
                            <th style="width: 120px;">Estado</th>
                            <th style="width: 190px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    @php $caratulaRecord = $reportPractice->generatedDocuments()->where('type', 'caratula')->first(); @endphp
                    <tr class="table-light">
                        <td><strong>0.1</strong></td>
                        <td>
                            Carátula del informe<br>
                            <small class="text-muted">Documento complementario · no cuenta en los 16 pasos</small>
                        </td>
                        <td><small>Se genera en el sistema</small></td>
                        <td>
                            <span class="badge bg-{{ $caratulaRecord?->status === 'aprobado_impresion' ? 'success' : ($caratulaRecord?->status === 'visto_bueno' ? 'primary' : 'secondary') }}">
                                {{ $caratulaRecord?->statusLabel() ?? 'Borrador' }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group" aria-label="Acciones de la carátula">
                                <a href="{{ route('generated.editor', [$reportPractice, 'caratula']) }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center justify-content-center gap-1" style="min-width: 88px;" title="Editar carátula en ONLYOFFICE">
                                    <i class="bi bi-pencil-square"></i><span>Editar</span>
                                </a>
                                <a href="{{ route('generated.preview', [$reportPractice, 'caratula']) }}" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center justify-content-center gap-1" style="min-width: 76px;" title="Ver carátula">
                                    <i class="bi bi-eye"></i><span>Ver</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @foreach ($reportSteps as $step)
                        <tr class="{{ $step['unlocked'] ? 'table-primary' : (! $step['unlocked'] && $step['status'] === 'Bloqueado' ? 'text-muted' : '') }}">
                            <td><strong>{{ $step['number'] }}</strong></td>
                            <td>
                                {{ $step['label'] }}
                                @if ($step['document_status'])
                                    <br><small class="text-muted">{{ $step['document_status'] }}</small>
                                @endif
                            </td>
                            <td><small>{{ $step['source'] }}</small></td>
                            <td>
                                <span class="badge bg-{{ $step['badge'] }}">
                                    @if (! $step['unlocked'] && $step['status'] === 'Bloqueado')
                                        <i class="bi bi-lock"></i>
                                    @endif
                                    {{ $step['status'] }}
                                </span>
                            </td>
                            <td>
                                @if ($step['action'] || $step['view_action'])
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Acciones del paso {{ $step['number'] }}">
                                        @if ($step['action'])
                                            @if ($step['requirement']->requiresUpload() && ! $step['approved'])
                                                <a href="{{ $step['action'] }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center justify-content-center gap-1" style="min-width: 88px;" title="Subir archivo del paso {{ $step['number'] }}">
                                                    <i class="bi bi-upload"></i><span>Subir</span>
                                                </a>
                                            @else
                                                <a href="{{ $step['action'] }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center justify-content-center gap-1" style="min-width: 88px;" title="Editar paso {{ $step['number'] }} en ONLYOFFICE">
                                                    <i class="bi bi-pencil-square"></i><span>Editar</span>
                                                </a>
                                            @endif
                                        @endif
                                        @if ($step['view_action'])
                                            <a href="{{ $step['view_action'] }}" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center justify-content-center gap-1" style="min-width: 76px;" title="Ver documento del paso {{ $step['number'] }}" @if ($step['requirement']->requiresUpload()) target="_blank" @endif>
                                                <i class="bi bi-eye"></i><span>Ver</span>
                                            </a>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <a href="{{ route('practices.show', $reportPractice) }}" class="btn btn-sm btn-outline-dark mt-3">
                Ver práctica y adjuntos
            </a>
        </div>
    </div>
@endif

{{-- Listado de postulaciones del estudiante. --}}
<h2 class="h5 mb-3">Mis postulaciones</h2>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Código</th><th>Empresa</th><th>Inicio</th><th>Fin</th><th>Estado</th><th></th></tr></thead>
            <tbody>
            @forelse ($practices as $p)
                <tr>
                    <td>{{ $p->code }}</td>
                    <td>{{ $p->company->name }}</td>
                    <td>{{ $p->start_date->format('d/m/Y') }}</td>
                    <td>{{ $p->end_date->format('d/m/Y') }}</td>
                    <td><span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $p->status)) }}</span></td>
                    <td><a href="{{ route('practices.show', $p) }}" class="btn btn-sm btn-outline-primary">Ver</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-3">No tienes postulaciones.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
