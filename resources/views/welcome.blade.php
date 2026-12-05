{{-- Vista pública de bienvenida: presenta el sistema y permite verificar certificados. --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento de Prácticas Preprofesionales · ISTEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family: system-ui, -apple-system, "Segoe UI", sans-serif; }
        .hero { background: linear-gradient(135deg, #111827 0%, #1f3a5f 100%); color: #fff; }
        .feature-icon { font-size: 2rem; }
        .footer { background: #111827; color: #cbd5e1; }
    </style>
</head>
<body>
{{-- Barra de navegación y accesos principales. --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
            <img src="{{ asset('images/logo-instituto.png') }}" alt="Logo" style="height: 38px;">
            <span class="d-none d-sm-inline">ISTEL · Prácticas Preprofesionales</span>
        </a>
        <div class="d-flex gap-2">
            <a href="#verificar" class="btn btn-outline-light btn-sm"><i class="bi bi-qr-code"></i> Verificar certificado</a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">Ir al panel</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-light btn-sm">Ingresar</a>
            @endauth
        </div>
    </div>
</nav>

{{-- Sección principal con presentación y verificador de certificados. --}}
<header class="hero py-5">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-light text-dark mb-3">Instituto Superior Tecnológico "El Libertador"</span>
                <h1 class="display-5 fw-bold">Seguimiento de Prácticas Preprofesionales</h1>
                <p class="lead mt-3">Gestiona la postulación por semestre (96 h en tercero y 144 h en cuarto), los documentos del informe y los certificados con verificación por QR, de acuerdo con los formatos institucionales.</p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg"><i class="bi bi-speedometer2"></i> Ir al panel</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-light btn-lg"><i class="bi bi-box-arrow-in-right"></i> Ingresar</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Registrarme como estudiante</a>
                    @endauth
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-lg" id="verificar">
                    <div class="card-body p-4">
                        <h2 class="h5 text-dark"><i class="bi bi-shield-check"></i> Verificar un certificado</h2>
                        <p class="small text-muted">Ingresa el código que aparece en el certificado o escanea el QR.</p>
                        {{-- Formulario de verificación por código. --}}
                        <form id="verifyForm">
                            <div class="input-group">
                                <input type="text" id="code" class="form-control" placeholder="CERT-2026-XXXXXXXXXX" required>
                                <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i></button>
                            </div>
                        </form>
                        @php($exampleCertificate = \App\Models\Certificate::where('stage', 'primera')->latest()->first())
                        @if ($exampleCertificate)
                            <div class="mt-3 small"><a href="{{ route('certificates.verify', $exampleCertificate->code) }}" class="text-decoration-none">Ver certificado de ejemplo</a></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- Tarjetas con las funcionalidades del sistema. --}}
<section class="container py-5">
    <div class="text-center mb-5">
        <h2 class="h3">Todo el proceso en un solo lugar</h2>
        <p class="text-muted">Diseñado para estudiantes, tutores y administración.</p>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="bi bi-person-check feature-icon text-primary"></i>
                    <h3 class="h6 mt-3">Postulación estudiantil</h3>
                    <p class="small text-muted mb-0">El estudiante postula, la administración aprueba y se asignan tutores académicos y empresariales.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="bi bi-hourglass-split feature-icon text-warning"></i>
                    <h3 class="h6 mt-3">96 h y 144 h por semestre</h3>
                    <p class="small text-muted mb-0">Registro de avances con actividad, fecha, ingreso y salida; el tutor revisa el documento completo.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="bi bi-file-earmark-check feature-icon text-success"></i>
                    <h3 class="h6 mt-3">Checklist y documentos</h3>
                    <p class="small text-muted mb-0">Los 16 documentos del informe y la generación de formatos con los datos de cada estudiante.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="bi bi-award feature-icon text-dark"></i>
                    <h3 class="h6 mt-3">Certificados por fase</h3>
                    <p class="small text-muted mb-0">Según el semestre: 96 h o 144 h, con código propio, QR y PDF descargable.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="bi bi-qr-code feature-icon text-info"></i>
                    <h3 class="h6 mt-3">Verificación pública</h3>
                    <p class="small text-muted mb-0">Cualquier persona puede escanear el QR y comprobar la autenticidad del certificado.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <i class="bi bi-bar-chart feature-icon text-secondary"></i>
                    <h3 class="h6 mt-3">Panel y reportes</h3>
                    <p class="small text-muted mb-0">Indicadores por rol, horas aprobadas y certificados emitidos por cada fase.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Información institucional. --}}
<section class="bg-light py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-4 text-center">
                <img src="{{ asset('images/logo-instituto.png') }}" alt="Logo del instituto" style="max-height: 160px;">
            </div>
            <div class="col-md-8">
                <h2 class="h4">Instituto Superior Tecnológico "El Libertador"</h2>
                <p class="text-muted">Sede Guaranda · Infraestructura 2 · Unidad Educativa 23 de Abril</p>
                <p>El sistema toma los formatos institucionales y los llena con la información real de cada estudiante: carrera, período, paralelo, semestre, cédula, correo institucional, tutores, empresa y avances aprobados.</p>
            </div>
        </div>
    </div>
</section>

{{-- Pie de página. --}}
<footer class="footer py-4">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        <span class="small">© {{ now()->year }} ISTEL · Seguimiento de Prácticas Preprofesionales</span>
        <span class="small">@auth <a href="{{ route('dashboard') }}" class="text-light">Panel</a> @else <a href="{{ route('login') }}" class="text-light">Ingresar</a> @endauth</span>
    </div>
</footer>

{{-- Redirección al verificador según el código ingresado. --}}
<script>
document.getElementById('verifyForm').addEventListener('submit', function (event) {
    event.preventDefault();
    const code = document.getElementById('code').value.trim();
    if (code) {
        window.location.href = '{{ url('/verificar') }}/' + encodeURIComponent(code);
    }
});
</script>
</body>
</html>
