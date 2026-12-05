{{-- Migas de pan dinámicas según la ruta actual. --}}
@php
    $routeName = request()->route()?->getName() ?? '';

    // Configuración de secciones, etiquetas e iconos.
    $sections = [
        'dashboard' => [null, 'Panel', 'bi-speedometer2'],
        'profile' => [null, 'Perfil', 'bi-person-badge'],
        'password.change' => [null, 'Cambiar contraseña', 'bi-shield-lock'],
        'reports' => ['reports.index', 'Reportes', 'bi-bar-chart-line'],
        'academic-periods' => ['academic-periods.index', 'Periodo', 'bi-calendar-range'],
        'companies' => ['companies.index', 'Empresas', 'bi-building'],
        'users' => ['users.index', 'Usuarios', 'bi-people'],
        'practices' => ['practices.index', 'Prácticas', 'bi-clipboard2-check'],
        'advances' => ['practices.index', 'Avances', 'bi-clock-history'],
        'generated' => ['practices.index', 'Documentos generados', 'bi-file-earmark-text'],
        'requirements' => ['practices.index', 'Requisitos', 'bi-list-check'],
        'documents' => ['practices.index', 'Documentos', 'bi-paperclip'],
        'certificates' => ['practices.index', 'Certificados', 'bi-award'],
    ];

    // Detección de la sección y la acción actual.
    $sectionPrefix = null;
    $section = null;

    foreach ($sections as $prefix => $data) {
        if ($routeName === $prefix || str_starts_with($routeName, $prefix . '.')) {
            $sectionPrefix = $prefix;
            $section = $data;
            break;
        }
    }

    $action = str_contains($routeName, '.')
        ? substr($routeName, strrpos($routeName, '.') + 1)
        : $routeName;

    $actionLabels = [
        'index' => 'Listado',
        'create' => 'Nuevo registro',
        'show' => 'Detalle',
        'edit' => 'Editar',
        'preview' => 'Vista previa',
        'editor' => 'Edición en línea',
        'verify' => 'Verificación',
    ];

    if ($sectionPrefix === 'practices' && $action === 'create') {
        $currentLabel = 'Nueva postulación';
    } else {
        $currentLabel = $actionLabels[$action] ?? $section[1] ?? 'Página actual';
    }
@endphp

{{-- Render de la miga de pan. --}}
<nav class="app-breadcrumb-wrap" aria-label="breadcrumb">
    <ol class="breadcrumb app-breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}"><i class="bi bi-house-door me-1"></i> Inicio</a>
        </li>
        @if ($section)
            @if ($section[0])
                <li class="breadcrumb-item">
                    <a href="{{ route($section[0]) }}"><i class="bi {{ $section[2] }} me-1"></i> {{ $section[1] }}</a>
                </li>
                <li class="breadcrumb-item active">{{ $currentLabel }}</li>
            @else
                <li class="breadcrumb-item active"><i class="bi {{ $section[2] }} me-1"></i> {{ $section[1] }}</li>
            @endif
        @else
            <li class="breadcrumb-item active">{{ $currentLabel }}</li>
        @endif
    </ol>
</nav>
