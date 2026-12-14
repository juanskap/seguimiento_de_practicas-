@extends('layouts.app')
{{-- Vista previa del documento generado en formato PDF. --}}
@section('title', 'Vista previa · ' . \App\Services\DocumentGenerationService::templates()[$type]['label'])
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1">Vista previa</h1>
        <p class="text-muted mb-0">{{ \App\Services\DocumentGenerationService::templates()[$type]['label'] }} · {{ $practice->student->user->name }}</p>
    </div>
    {{-- Acciones de apertura, edición y descarga. --}}
    <div class="btn-group flex-wrap">
        <a href="{{ $renderUrl }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="bi bi-box-arrow-up-right"></i> Abrir PDF</a>
        @if ($canEdit)
            <a href="{{ $editorUrl }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil"></i> Editar en línea</a>
        @elseif (!empty($canViewOnline))
            <a href="{{ $editorUrl }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i> Ver en línea</a>
        @endif
    </div>

    {{-- Mostrar anotaciones al estudiante --}}
    @if ($record->flagged_text || $record->annotations)
        <div class="alert alert-info small mt-3">
            <i class="bi bi-info-circle"></i>
            @if ($record->flagged_text)
                <strong>Texto marcado:</strong> “{{ $record->flagged_text }}”<br>
            @endif
            @if ($record->annotations)
                <strong>Notas de formato:</strong> {{ $record->annotations }}
            @endif
        </div>
    @endif
        @if ($approved)
            <form method="POST" action="{{ $downloadUrl }}" target="_blank">
                @csrf
                <button class="btn btn-dark btn-sm" name="action" value="download"><i class="bi bi-file-earmark-pdf"></i> Descargar PDF</button>
                <button class="btn btn-outline-dark btn-sm" name="action" value="word"><i class="bi bi-file-earmark-word"></i> Descargar Word</button>
            </form>
        @endif
        <a href="{{ route('generated.index', $practice) }}" class="btn btn-outline-secondary btn-sm">Volver</a>
    </div>
</div>

{{-- Aviso sobre el PDF mostrado. --}}
<div class="alert alert-light small">
    <i class="bi bi-file-earmark-pdf"></i> Esta vista muestra el PDF convertido desde el Word original del documento.
</div>

{{-- Visor embebido del documento. --}}
<div class="card">
    <div class="card-body p-0">
        <iframe src="{{ $renderUrl }}" style="width: 100%; height: 75vh; border: 0;"></iframe>
    </div>
</div>
@endsection
