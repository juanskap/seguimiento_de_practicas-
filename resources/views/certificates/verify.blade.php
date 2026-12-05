{{-- Página pública para verificar la autenticidad de un certificado. --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de certificado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="text-center mb-4">
                <img src="{{ asset('images/logo-instituto.png') }}" alt="Logo del instituto" style="max-height: 90px;" class="mb-3">
                <h1 class="h3">Verificación de certificado</h1>
            </div>

            {{-- Certificado válido encontrado. --}}
            @if ($certificate)
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white text-center">
                        <h4 class="mb-0"><i class="bi bi-check-circle-fill"></i> Certificado válido · {{ $certificate->stageLabel() }}</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h2 class="h5">{{ $certificate->institute_name }}</h2>
                            <p class="text-muted mb-1">CERTIFICADO DE PRÁCTICAS PREPROFESIONALES</p>
                            <span class="badge bg-dark">Código: {{ $certificate->code }}</span>
                        </div>
                        <p class="text-center">{{ $certificate->institute_text }}</p>
                        <hr>
                        {{-- Datos del certificado verificado. --}}
                        <dl class="row">
                            <dt class="col-sm-4">Estudiante</dt><dd class="col-sm-8">{{ $certificate->student_name }}</dd>
                            <dt class="col-sm-4">Documento</dt><dd class="col-sm-8">{{ $certificate->student_document }}</dd>
                            <dt class="col-sm-4">Carrera</dt><dd class="col-sm-8">{{ $certificate->career }}</dd>
                            <dt class="col-sm-4">Empresa</dt><dd class="col-sm-8">{{ $certificate->company_name }}</dd>
                            <dt class="col-sm-4">Puesto</dt><dd class="col-sm-8">{{ $certificate->position }}</dd>
                            <dt class="col-sm-4">Etapa</dt><dd class="col-sm-8">{{ $certificate->stageLabel() }}</dd>
                            <dt class="col-sm-4">Horas</dt><dd class="col-sm-8">{{ $certificate->hoursLabel() }}</dd>
                            <dt class="col-sm-4">Periodo</dt><dd class="col-sm-8">{{ $certificate->start_date?->format('d/m/Y') }} al {{ $certificate->end_date?->format('d/m/Y') }}</dd>
                            <dt class="col-sm-4">Tutor académico</dt><dd class="col-sm-8">{{ $certificate->academic_tutor_name }}</dd>
                            <dt class="col-sm-4">Tutor empresarial</dt><dd class="col-sm-8">{{ $certificate->company_tutor_name }}</dd>
                            <dt class="col-sm-4">Fecha de emisión</dt><dd class="col-sm-8">{{ $certificate->issued_at->format('d/m/Y') }}</dd>
                        </dl>
                        {{-- Acciones de descarga. --}}
                        <div class="text-center mt-4">
                            <a href="{{ route('certificates.download', $certificate) }}" class="btn btn-dark btn-lg">
                                <i class="bi bi-download"></i> Descargar certificado (PDF)
                            </a>
                        </div>
                    </div>
                </div>
            {{-- Mensaje cuando el código no existe. --}}
            @else
                <div class="card shadow-sm">
                    <div class="card-header bg-danger text-white text-center"><h4 class="mb-0">Certificado no encontrado</h4></div>
                    <div class="card-body text-center p-5">
                        <p class="lead">No existe ningún certificado con el código <strong>{{ $code }}</strong>.</p>
                        <p class="text-muted">Verifica que el código sea correcto o comunícate con el instituto.</p>
                    </div>
                </div>
            @endif

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="btn btn-link btn-sm">Ir al sistema</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
