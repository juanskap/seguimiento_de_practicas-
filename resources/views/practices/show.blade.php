@extends('layouts.app')
{{-- Detalle de la práctica con fases, avances, checklist y documentos. --}}
@section('title', 'Práctica ' . $practice->code)
@section('content')
{{-- Permisos calculados para el checklist y las cargas. --}}
@php
    $canMarkChecklist = auth()->user()->isSystemAdmin()
        || (auth()->user()->isAcademicTutor() && $practice->academic_tutor_id === auth()->user()->tutor?->id);
    $canUpload = auth()->user()->isAdmin()
        || (auth()->user()->isStudent() && $practice->student_id === auth()->user()->student?->id)
        || (auth()->user()->isAcademicTutor() && $practice->academic_tutor_id === auth()->user()->tutor?->id);
@endphp
{{-- Encabezado con estado y acciones según el rol. --}}
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">{{ $practice->code }}</h1>
        <span class="badge bg-{{ $practice->status === 'completada' ? 'success' : ($practice->status === 'en_curso' ? 'primary' : 'secondary') }}">{{ ucfirst(str_replace('_', ' ', $practice->status)) }}</span>
        @if ($practice->semester)
            <span class="badge bg-info text-dark">{{ $practice->semesterLabel() }}</span>
        @endif
        @if ($practice->practice_code)
            <span class="badge bg-light text-dark border">Código práctica: {{ $practice->practice_code }}</span>
        @endif
    </div>
    <div class="btn-group flex-wrap">
        @if (auth()->user()->isAdmin())
            @if ($practice->status === 'postulada')
                <form action="{{ route('practices.approve', $practice) }}" method="POST">@csrf<button class="btn btn-success btn-sm">Aprobar</button></form>
            @endif
            @if ($practice->status === 'aprobada')
                <form action="{{ route('practices.start', $practice) }}" method="POST">@csrf<button class="btn btn-primary btn-sm">Iniciar práctica</button></form>
            @endif
            <a href="{{ route('practices.edit', $practice) }}" class="btn btn-outline-primary btn-sm">Editar</a>
        @endif
        <a href="{{ route('generated.index', $practice) }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-files"></i> Documentos del informe</a>
        <a href="{{ route('practices.index') }}" class="btn btn-outline-secondary btn-sm">Volver</a>
    </div>
</div>

{{-- Aviso de fechas fuera del periodo referencial. --}}
@if ($outsidePeriod)
    <div class="alert alert-warning small">
        <i class="bi bi-exclamation-triangle"></i> Esta postulación tiene fechas fuera del periodo referencial de <strong>{{ $period->semesterLabel() }}</strong> ({{ $period->dateRangeLabel() }}). Se registró normalmente, pero las horas pueden no cuadrar con el semestre.
    </div>
@endif

<div class="row g-3">
    <div class="col-md-8">
        {{-- Datos generales de la práctica. --}}
        <div class="card mb-3">
            <div class="card-header"><h5 class="mb-0">Datos de la práctica</h5></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6"><strong>Estudiante:</strong> {{ $practice->student->user->name }}<br><small class="text-muted">{{ $practice->student->student_code }}</small></div>
                    <div class="col-md-6"><strong>Cédula:</strong> {{ $practice->student->document_number }}</div>
                    <div class="col-md-6 mt-2"><strong>Carrera:</strong> {{ $practice->student->career ?? '—' }}</div>
                    <div class="col-md-6 mt-2"><strong>Período / paralelo / semestre:</strong> {{ $practice->student->period ?? '—' }} / {{ $practice->student->parallel ?? '—' }} / {{ $practice->student->cycle ?? '—' }}</div>
                    <div class="col-md-6 mt-2"><strong>Correo institucional:</strong> {{ $practice->student->institutional_email ?? $practice->student->user->email }}</div>
                    <div class="col-md-6 mt-2"><strong>Empresa:</strong> {{ $practice->company->name }}</div>
                    <div class="col-md-6 mt-2"><strong>Ubicación:</strong> {{ $practice->company->address ?? '—' }} {{ $practice->company->canton ? '· ' . $practice->company->canton : '' }} {{ $practice->company->province ? '· ' . $practice->company->province : '' }}</div>
                    <div class="col-md-6 mt-2"><strong>Tutor / supervisor empresarial:</strong> {{ $practice->tutor?->displayName() ?? 'Sin asignar' }}</div>
                    <div class="col-md-6 mt-2"><strong>Tutor académico:</strong> {{ $practice->academicTutor?->user->name ?? 'Sin asignar' }}</div>
                    <div class="col-md-6 mt-2"><strong>Puesto / área:</strong> {{ $practice->position }}</div>
                    <div class="col-md-6 mt-2"><strong>Inicio:</strong> {{ $practice->start_date->format('d/m/Y') }}</div>
                    <div class="col-md-6 mt-2"><strong>Fin:</strong> {{ $practice->end_date->format('d/m/Y') }}</div>
                </div>
                @if ($practice->notes)
                    <hr><p class="mb-0"><strong>Observaciones:</strong> {{ $practice->notes }}</p>
                @endif
            </div>
        </div>

        {{-- Fases, avances y certificados. --}}
        <h2 class="h5 mb-3"><i class="bi bi-clipboard2-check text-primary me-2"></i> Fases, avances y certificados</h2>
        @foreach ($practice->stages as $stage)
            @php $stageCertificate = $practice->certificateFor($stage->stage); @endphp
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>{{ $stage->label() }}</strong>
                    <span class="badge bg-{{ $stage->status === 'completada' ? 'success' : 'secondary' }}">{{ ucfirst($stage->status) }}</span>
                </div>
                <div class="card-body">
                    <p class="mb-1 small text-muted">
                        @if ($stage->start_date) {{ $stage->start_date->format('d/m/Y') }} al {{ $stage->end_date?->format('d/m/Y') }} @endif
                    </p>
                    <div class="progress mb-3" style="height: 20px;">
                        <div class="progress-bar bg-{{ $stage->stage === 'primera' ? 'info' : 'primary' }}" style="width: {{ $stage->progressPercent() }}%">
                            {{ $stage->approvedHours() }} / {{ $stage->required_hours }} h
                        </div>
                    </div>

                    {{-- Certificado emitido o pendiente de la fase. --}}
                    @if ($stageCertificate)
                        <div class="alert alert-success d-flex justify-content-between align-items-center py-2 small">
                            <span><i class="bi bi-award"></i> Certificado de {{ $stage->required_hours }} h emitido: <strong>{{ $stageCertificate->code }}</strong></span>
                            <span class="btn-group">
                                <a href="{{ route('certificates.show', $stageCertificate) }}" class="btn btn-sm btn-outline-dark">Ver</a>
                                <a href="{{ route('certificates.download', $stageCertificate) }}" class="btn btn-sm btn-outline-dark">PDF</a>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('certificates.edit', $stageCertificate) }}" class="btn btn-sm btn-outline-dark">Editar</a>
                                @endif
                            </span>
                        </div>
                    @elseif ($stage->status === 'completada')
                        @if ($practice->print_approved_at && auth()->user()->isAdmin())
                            <a href="{{ route('certificates.create', [$practice, $stage]) }}" class="btn btn-sm btn-dark mb-3">
                                <i class="bi bi-award"></i> Emitir certificado de {{ $stage->required_hours }} h
                            </a>
                        @else
                            <div class="alert alert-warning small py-2 mb-3">
                                Certificado pendiente: el coordinador debe aprobar la impresión del informe.
                            </div>
                        @endif
                    @endif

                    @if (($practice->status === 'en_curso' || auth()->user()->isAdmin()) && $stage->status !== 'completada')
                        <a href="{{ route('advances.create', [$practice, $stage]) }}" class="btn btn-sm btn-outline-primary mb-3">
                            <i class="bi bi-plus-lg"></i> Registrar avance
                        </a>
                    @endif

                    {{-- Avances registrados en la fase. --}}
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead><tr><th>Fecha</th><th>Ingreso</th><th>Salida</th><th>Actividad</th><th>Horas</th><th>Estado</th><th></th></tr></thead>
                            <tbody>
                            @forelse ($stage->advances as $advance)
                                @php
                                    $advanceLabel = $advance->status === 'registrado' ? 'Registrado' : ucfirst($advance->status);
                                    $advanceColor = $advance->status === 'registrado' || $advance->status === 'aprobado'
                                        ? 'success'
                                        : ($advance->status === 'rechazado' ? 'danger' : 'warning');
                                @endphp
                                <tr>
                                    <td>{{ $advance->date->format('d/m/Y') }}</td>
                                    <td>{{ $advance->entry_time ?? '—' }}</td>
                                    <td>{{ $advance->exit_time ?? '—' }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($advance->activity, 50) }}</td>
                                    <td>{{ $advance->hours }} h</td>
                                    <td>
                                        <span class="badge bg-{{ $advanceColor }}">{{ $advanceLabel }}</span>
                                    </td>
                                    <td>
                                        @if ($advance->status === 'pendiente' && (auth()->user()->isAdmin() || auth()->user()->isAcademicTutor()))
                                            <form class="d-inline" action="{{ route('advances.approve', $advance) }}" method="POST">@csrf<button class="btn btn-sm btn-success" title="Aprobar"><i class="bi bi-check-lg"></i></button></form>
                                            <form class="d-inline" action="{{ route('advances.reject', $advance) }}" method="POST">@csrf<button class="btn btn-sm btn-outline-danger" title="Rechazar"><i class="bi bi-x-lg"></i></button></form>
                                        @endif
                                        @if (auth()->user()->isAdmin() || $advance->user_id === auth()->id())
                                            <form class="d-inline" action="{{ route('advances.destroy', $advance) }}" method="POST">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" title="Eliminar" onclick="return confirm('¿Eliminar este avance?')"><i class="bi bi-trash"></i></button></form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted py-2">Sin avances registrados.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- Checklist del informe de prácticas. --}}
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Checklist del informe de prácticas</h5>
                <span class="badge bg-secondary">{{ $practice->requirements->where('status', 'cumple')->count() }} / {{ $practice->requirements->count() }}</span>
            </div>
            <div class="card-body">
                <div class="alert alert-light small border">
                    La carátula se muestra como <strong>0.1</strong> y es complementaria. El checklist se marca <strong>en orden, del paso 1 al 16</strong>. Solo se puede marcar el paso actual; al darlo por cumplido se habilita el siguiente. Los requisitos marcados como <strong>Requiere archivo</strong> deben adjuntarse antes de marcarlos. Cuando todo esté completo, el coordinador aprueba la impresión.
                </div>
                @if ($checklistSteps->isEmpty())
                    <p class="text-muted small mb-0">No hay requisitos registrados para esta práctica.</p>
                @else
                    {{-- Tabla de requisitos del checklist. --}}
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 45px;">N.º</th>
                                    <th style="width: 35%">Documento</th>
                                    <th>Estado</th>
                                    <th>Archivo</th>
                                    <th>Observaciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            @php $caratulaRecord = $practice->generatedDocuments()->where('type', 'caratula')->first(); @endphp
                            <tr class="table-light">
                                <td><strong>0.1</strong></td>
                                <td>
                                    <small>Carátula del informe</small><br>
                                    <small class="text-muted">Documento complementario · no se marca en el checklist</small>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $caratulaRecord?->status === 'aprobado_impresion' ? 'success' : ($caratulaRecord?->status === 'visto_bueno' ? 'primary' : 'secondary') }}">
                                        {{ $caratulaRecord?->statusLabel() ?? 'Borrador' }}
                                    </span>
                                </td>
                                <td><a href="{{ route('generated.index', $practice) }}#caratula" class="small text-decoration-none">Abrir</a></td>
                                <td><small class="text-muted">—</small></td>
                            </tr>
                            @foreach ($checklistSteps as $step)
                                @php $requirement = $step['requirement']; @endphp
                                <tr class="{{ $step['unlocked'] ? 'table-primary' : ($step['status'] === 'Bloqueado' ? 'text-muted' : '') }}">
                                    <td><strong>{{ $step['number'] }}</strong></td>
                                    <td>
                                        <small>{{ $requirement->label }}</small><br>
                                        <small class="text-muted">{{ $requirement->sourceLabel() }}</small>
                                        @if ($step['unlocked'])
                                            <br><span class="badge bg-primary mt-1">Paso actual</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($canMarkChecklist && ($step['unlocked'] || auth()->user()->isSystemAdmin()))
                                            <form action="{{ route('requirements.update', [$practice, $requirement]) }}" method="POST" class="d-flex gap-1 flex-wrap">
                                                @csrf @method('PUT')
                                                <select class="form-select form-select-sm" name="status" style="width: 110px;">
                                                    @foreach (['pendiente' => 'Pendiente', 'cumple' => 'Cumple', 'no_cumple' => 'No cumple'] as $value => $label)
                                                        <option value="{{ $value }}" {{ $requirement->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                                <select class="form-select form-select-sm" name="document_id" style="width: 135px;">
                                                    <option value="">Sin archivo</option>
                                                    @foreach ($practice->documents as $doc)
                                                        <option value="{{ $doc->id }}" {{ $requirement->document_id == $doc->id ? 'selected' : '' }}>{{ \Illuminate\Support\Str::limit($doc->title, 22) }}</option>
                                                    @endforeach
                                                </select>
                                                <input type="text" class="form-control form-control-sm" name="notes" value="{{ $requirement->notes }}" placeholder="Nota" style="width: 110px;">
                                                <button class="btn btn-sm btn-outline-primary"><i class="bi bi-check-lg"></i></button>
                                            </form>
                                        @else
                                            <span class="badge bg-{{ $step['badge'] }}">
                                                @if ($step['status'] === 'Bloqueado')<i class="bi bi-lock"></i> @endif{{ $step['status'] }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($requirement->document)
                                            <a href="{{ route('documents.download', $requirement->document) }}" target="_blank"><i class="bi bi-paperclip"></i> Ver</a>
                                        @elseif ($requirement->requiresUpload())
                                            <span class="badge bg-warning text-dark">Falta archivo</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td><small class="text-muted">{{ $requirement->notes ?: '—' }}</small></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        {{-- Resumen del estado del informe. --}}
        <div class="card mb-3">
            <div class="card-header"><h5 class="mb-0">Estado del informe</h5></div>
            <div class="card-body small">
                <div class="d-flex justify-content-between">
                    <span>Documentos con visto bueno</span>
                    <strong>{{ $practice->generatedDocuments()->whereIn('status', ['visto_bueno', 'aprobado_impresion'])->count() }}/{{ count(\App\Services\DocumentGenerationService::templates()) }}</strong>
                </div>
                <div class="d-flex justify-content-between mt-1">
                    <span>Checklist completo</span>
                    <strong>{{ $practice->requirements->where('status', 'cumple')->count() }}/{{ $practice->requirements->count() }}</strong>
                </div>
                <div class="d-flex justify-content-between mt-1">
                    <span>Impresión</span>
                    <strong class="{{ $practice->print_approved_at ? 'text-success' : 'text-muted' }}">{{ $practice->print_approved_at ? 'Aprobada' : 'Pendiente' }}</strong>
                </div>
                <hr>
                @if (auth()->user()->isAdmin() && ! $practice->print_approved_at && $practice->generatedDocumentsReady() && $practice->checklistComplete())
                    <form action="{{ route('generated.approvePrint', $practice) }}" method="POST">
                        @csrf
                        <button class="btn btn-dark btn-sm w-100"><i class="bi bi-printer"></i> Aprobar impresión</button>
                    </form>
                @endif
                <a href="{{ route('generated.index', $practice) }}" class="btn btn-sm btn-outline-dark w-100 mt-2">Abrir documentos del informe</a>
            </div>
        </div>

        {{-- Resumen de horas y certificados. --}}
        <div class="card mb-3">
            <div class="card-header"><h5 class="mb-0">Resumen</h5></div>
            <div class="card-body text-center">
                <div class="display-6">{{ $practice->approvedHours() }}<small class="fs-6 text-muted"> / {{ $practice->requiredHours() }} h</small></div>
                <div class="progress mt-2" style="height: 20px;"><div class="progress-bar" style="width: {{ $practice->progressPercent() }}%">{{ $practice->progressPercent() }}%</div></div>
                <hr>
                @foreach ($practice->stages as $stage)
                    @php $stageCertificate = $practice->certificateFor($stage->stage); @endphp
                    <div class="d-flex justify-content-between small">
                        <span>{{ $stage->stage === 'primera' ? 'Certificado 96 h' : 'Certificado 144 h' }}</span>
                        @if ($stageCertificate)
                            <a href="{{ route('certificates.show', $stageCertificate) }}" class="badge bg-success text-decoration-none">{{ $stageCertificate->code }}</a>
                        @else
                            <span class="badge bg-secondary">Pendiente</span>
                        @endif
                    </div>
                @endforeach
                @if ($practice->isComplete())
                    @if ($practice->print_approved_at)
                        <div class="alert alert-success mt-3 mb-0 py-2 small">¡Proceso completado! Cada etapa tiene su certificado.</div>
                    @else
                        <div class="alert alert-warning mt-3 mb-0 py-2 small">Fases completadas. Falta la aprobación de impresión para generar los certificados.</div>
                    @endif
                @endif
            </div>
        </div>

        {{-- Documentos y espacios para adjuntos. --}}
        <div class="card" id="adjuntos">
            <div class="card-header"><h5 class="mb-0">Documentos</h5></div>
            <div class="card-body">
                @forelse ($practice->documents as $doc)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <a href="{{ route('documents.download', $doc) }}" class="text-truncate" style="max-width: 180px;" title="{{ $doc->file_name }}">
                            <i class="bi bi-file-earmark"></i> {{ $doc->title }}
                        </a>
                        @if (auth()->user()->isAdmin() || $doc->uploaded_by === auth()->id())
                            <form action="{{ route('documents.destroy', $doc) }}" method="POST">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger py-0"><i class="bi bi-trash"></i></button></form>
                        @endif
                    </div>
                @empty
                    <p class="text-muted small">No hay documentos.</p>
                @endforelse

                <hr>
                <h6 class="small fw-bold">Espacios para adjuntos del informe</h6>
                <p class="text-muted small">Son los documentos que no se generan automáticamente. Súbelos aquí y el tutor académico los selecciona en el checklist.</p>
                @foreach ($practice->requirements->filter(fn ($requirement) => $requirement->requiresUpload()) as $requirement)
                    <div class="border rounded p-2 mb-2">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <small>
                                <span class="badge bg-light text-dark border">Paso {{ \App\Models\PracticeRequirement::stepNumber($requirement->key) }}</span>
                                <i class="bi bi-paperclip"></i> {{ $requirement->label }}
                            </small>
                            @if ($requirement->document)
                                <a href="{{ route('documents.download', $requirement->document) }}" target="_blank" class="small text-decoration-none">Ver archivo</a>
                            @else
                                <span class="badge bg-warning text-dark">Sin archivo</span>
                            @endif
                        </div>
                        @if ($canUpload && (! $currentRequirement || $currentRequirement->id === $requirement->id || auth()->user()->isSystemAdmin()))
                            <form action="{{ route('documents.store', $practice) }}" method="POST" enctype="multipart/form-data" class="mt-2">
                                @csrf
                                <input type="hidden" name="type" value="{{ $requirement->key }}">
                                <input type="hidden" name="title" value="{{ $requirement->label }}">
                                <div class="input-group input-group-sm">
                                    <input type="file" class="form-control" name="file" required>
                                    <button class="btn btn-outline-primary">Subir</button>
                                </div>
                            </form>
                        @endif
                    </div>
                @endforeach

                @if ($canUpload)
                    <hr>
                    <form action="{{ route('documents.store', $practice) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <select class="form-select form-select-sm" name="type">
                                @foreach (App\Models\Document::types() as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2"><input type="text" class="form-control form-control-sm" name="title" placeholder="Título del documento" required></div>
                        <div class="mb-2"><input type="file" class="form-control form-control-sm" name="file" required></div>
                        <button class="btn btn-sm btn-outline-primary w-100">Subir documento</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
