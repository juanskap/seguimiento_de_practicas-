{{-- Layout principal de la aplicación: navegación, alertas y contenido para usuarios autenticados. --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Seguimiento de Prácticas')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @include('layouts.partials.style')
    @stack('styles')
</head>
<body class="@yield('body_class', 'bg-light')">
    {{-- Navegación visible solo para usuarios autenticados. --}}
    @auth
    <nav class="navbar navbar-expand-lg navbar-dark app-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                <img src="{{ asset('images/logo-instituto.png') }}" alt="Logo">
                <span>Seguimiento de Prácticas</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                {{-- Enlaces del menú según el rol del usuario. --}}
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Panel</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('practices.*', 'advances.*', 'generated.*', 'requirements.*', 'documents.*', 'certificates.*') && ! request()->routeIs('practices.create') ? 'active' : '' }}" href="{{ route('practices.index') }}"><i class="bi bi-clipboard2-check"></i> Prácticas</a></li>
                    @if (auth()->user()->isStudent())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('practices.create') ? 'active' : '' }}" href="{{ route('practices.create') }}"><i class="bi bi-send"></i> Postular</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link {{ request()->is('verificar*') ? 'active' : '' }}" href="{{ url('/verificar') }}" target="_blank"><i class="bi bi-qr-code-scan"></i> Verificar certificado</a></li>
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('academic-periods.*') ? 'active' : '' }}" href="{{ route('academic-periods.index') }}"><i class="bi bi-calendar-range"></i> Periodo</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('companies.*') ? 'active' : '' }}" href="{{ route('companies.index') }}"><i class="bi bi-building"></i> Empresas</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}"><i class="bi bi-people"></i> Usuarios</a></li>
                    @endif
                    @if (auth()->user()->isAdmin() || auth()->user()->isAcademicTutor())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}"><i class="bi bi-bar-chart-line"></i> Reportes</a></li>
                    @endif
                </ul>
                <ul class="navbar-nav">
                    {{-- Menú desplegable de cuenta y cierre de sesión. --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle p-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="{{ auth()->user()->name }}">
                            @if (auth()->user()->avatarUrl())
                                <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">
                            @else
                                <i class="bi bi-person-circle fs-5"></i>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="dropdown-header">
                                <strong>{{ auth()->user()->name }}</strong><br>
                                <small>{{ auth()->user()->email }}</small><br>
                                <small class="text-muted">{{ auth()->user()->roleLabel() }}</small>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('profile') }}"><i class="bi bi-person-badge"></i> Perfil</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('password.change') }}"><i class="bi bi-shield-lock"></i> Cambiar contraseña</a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                @if (auth()->user()->isAcademicTutor())
                                    <a class="dropdown-item" href="#">
                                        <i class="bi bi-bell me-2"></i>
                                        Notificaciones
                                        <span id="tutor-notif-count" class="badge bg-danger small">{{ $tutorNotifCount ?? 0 }}</span>
                                    </a>
                                @endif
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    @endauth

    {{-- Contenido principal con migas de pan y mensajes del sistema. --}}
    <main class="container app-content py-4">
        @include('layouts.partials.breadcrumbs')

        {{-- Mensajes de éxito, advertencia y errores de validación. --}}
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle"></i> {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Contenido específico de cada vista. --}}
        @yield('content')
    </main>

    {{-- Pie de página institucional. --}}
    <footer class="app-footer py-3">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; {{ date('Y') }} Instituto Superior Tecnológico &ldquo;El Libertador&rdquo; · Seguimiento de Prácticas Preprofesionales</span>
            <a href="{{ url('/verificar') }}" target="_blank"><i class="bi bi-qr-code-scan me-1"></i> Verificar certificado</a>
        </div>
    </footer>

    {{-- Scripts de Bootstrap y de cada vista. --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
