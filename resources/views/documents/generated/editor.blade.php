@extends('layouts.app')
{{-- Editor en línea del documento Word mediante ONLYOFFICE. --}}
@section('title', ($canEdit ? 'Edición' : 'Vista') . ' en línea · ' . \App\Services\DocumentGenerationService::templates()[$type]['label'])
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-1">{{ $canEdit ? 'Edición en línea' : 'Vista en línea' }}</h1>
        <p class="text-muted mb-0">
            {{ \App\Services\DocumentGenerationService::templates()[$type]['label'] }} ·
            {{ $practice->student->user->name }}
        </p>
    </div>
    <a href="{{ $indexUrl }}" class="btn btn-outline-secondary btn-sm">Volver</a>
</div>

{{-- Indicaciones para guardar y enviar a revisión. --}}
<div class="alert alert-info small">
    <i class="bi bi-info-circle"></i>
    @if ($canEdit)
        Estás editando el documento Word original con ONLYOFFICE. Para guardar, cierra el editor o usa el botón
        <strong>Guardar</strong>. Después envíalo a revisión.
    @else
        Estás viendo el documento en modo de solo lectura. Puedes revisarlo aquí sin modificarlo.
    @endif
</div>

{{-- Contenedor del editor. --}}
<div class="card">
    <div class="card-body p-0">
        <div id="onlyoffice-editor" style="width: 100%; height: 78vh;"></div>
    </div>
</div>

{{-- Acciones para guardar o volver. --}}
<div class="d-flex flex-wrap gap-2 mt-3">
    @if ($canEdit)
        <form id="submit-form" action="{{ $submitUrl }}" method="POST">
            @csrf
            <button id="submit-button" class="btn btn-dark">
                <i class="bi bi-send"></i> Guardar y enviar a revisión
            </button>
        </form>
        <a href="{{ $indexUrl }}" class="btn btn-outline-secondary">Volver sin enviar</a>
    @else
        <a href="{{ $indexUrl }}" class="btn btn-outline-secondary">Volver</a>
    @endif
</div>
@endsection

{{-- Carga del editor y envío del documento. --}}
@push('scripts')
<script src="{{ $apiUrl }}"></script>
<script>
    let editorInstance = null;

    window.onload = function () {
        if (typeof DocsAPI === 'undefined') {
            document.getElementById('onlyoffice-editor').innerHTML =
                '<div class="alert alert-danger m-3">No se pudo cargar ONLYOFFICE. Verifica que el servicio esté iniciado.</div>';
            return;
        }

        const config = @json($config);
        config.width = '100%';
        config.height = Math.max(560, window.innerHeight - 260) + 'px';

        editorInstance = new DocsAPI.DocEditor('onlyoffice-editor', config);
    };

    const submitForm = document.getElementById('submit-form');
    if (submitForm) {
        submitForm.addEventListener('submit', function (event) {
            const button = document.getElementById('submit-button');

            if (!editorInstance || typeof editorInstance.requestClose !== 'function') {
                return;
            }

            event.preventDefault();
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Guardando el Word…';
            editorInstance.requestClose();

            window.setTimeout(function () {
                submitForm.submit();
            }, 12000);
        });
    }
</script>
@endpush
