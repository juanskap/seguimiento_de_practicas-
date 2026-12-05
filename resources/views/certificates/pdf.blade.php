{{-- Plantilla PDF del certificado de prácticas. --}}
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; margin: 0; padding: 0; color: #222; }
    .border { border: 8px solid #1f2937; margin: 16px; padding: 22px 30px; position: relative; }
    .inner-border { border: 1px solid #9ca3af; padding: 26px 26px; text-align: center; }
    .logo { max-height: 70px; margin-bottom: 8px; }
    h1 { font-size: 17px; margin: 0 0 4px; letter-spacing: 1px; }
    h2 { font-size: 14px; margin: 0 0 14px; color: #4b5563; font-weight: normal; }
    p { font-size: 12px; line-height: 1.6; margin: 8px 0; }
    .name { font-size: 19px; font-weight: bold; margin: 14px 0; color: #111827; }
    .stage { font-size: 13px; font-weight: bold; color: #1f2937; margin-bottom: 12px; }
    .details { font-size: 11px; margin-top: 18px; width: 100%; }
    .details td { padding: 4px 8px; }
    .label { color: #6b7280; text-align: right; font-weight: bold; width: 35%; }
    .value { text-align: left; }
    .footer { margin-top: 20px; font-size: 9px; color: #6b7280; }
    .signatures { margin-top: 28px; width: 100%; font-size: 10px; }
    .signatures td { width: 33%; text-align: center; vertical-align: top; }
    .line { border-top: 1px solid #374151; padding-top: 6px; margin-top: 28px; }
    .qr { margin-top: 12px; }
    .code { font-family: monospace; font-size: 10px; background: #f3f4f6; padding: 5px 10px; }
</style>
</head>
<body>
{{-- Contenido del certificado dentro del marco. --}}
<div class="border">
    <div class="inner-border">
        @if (file_exists(public_path('images/logo-instituto.jpg')))
            <img class="logo" src="{{ public_path('images/logo-instituto.jpg') }}" alt="Logo">
        @elseif (file_exists(public_path('images/logo-instituto.png')))
            <img class="logo" src="{{ public_path('images/logo-instituto.png') }}" alt="Logo">
        @endif
        <h1>{{ strtoupper($certificate->institute_name) }}</h1>
        <h2>CERTIFICADO DE PRÁCTICAS PREPROFESIONALES EN EL ENTORNO LABORAL REAL</h2>

        <div class="stage">{{ strtoupper($certificate->stageLabel()) }} · {{ strtoupper($certificate->hoursLabel()) }}</div>

        <p>{{ $certificate->institute_text }}</p>

        <div class="name">{{ $certificate->student_name }}</div>

        <p>
            Identificado con documento N° {{ $certificate->student_document }},
            de la carrera {{ $certificate->career }},
            ha cumplido satisfactoriamente {{ $certificate->stagePhrase() }} del proceso de
            formación práctica en <strong>{{ $certificate->company_name }}</strong>,
            en el puesto de {{ $certificate->position }},
            durante el periodo del
            {{ $certificate->start_date?->format('d/m/Y') }} al
            {{ $certificate->end_date?->format('d/m/Y') }},
            con un total de <strong>{{ $certificate->hoursLabel() }}</strong>.
        </p>

        {{-- Tabla de datos de la práctica. --}}
        <table class="details">
            <tr><td class="label">Empresa:</td><td class="value">{{ $certificate->company_name }}</td></tr>
            <tr><td class="label">Puesto:</td><td class="value">{{ $certificate->position }}</td></tr>
            <tr><td class="label">Inicio:</td><td class="value">{{ $certificate->start_date?->format('d/m/Y') }}</td></tr>
            <tr><td class="label">Final:</td><td class="value">{{ $certificate->end_date?->format('d/m/Y') }}</td></tr>
            <tr><td class="label">Horas certificadas:</td><td class="value">{{ $certificate->hoursLabel() }}</td></tr>
            <tr><td class="label">Tutor académico:</td><td class="value">{{ $certificate->academic_tutor_name }}</td></tr>
            <tr><td class="label">Tutor empresarial:</td><td class="value">{{ $certificate->company_tutor_name }}</td></tr>
            <tr><td class="label">Fecha de emisión:</td><td class="value">{{ $certificate->issued_at->format('d/m/Y') }}</td></tr>
        </table>

        {{-- QR y código de verificación. --}}
        @if (Storage::disk('public')->exists("certificates/{$certificate->code}.png"))
            <div class="qr">
                <img src="{{ storage_path('app/public/certificates/' . $certificate->code . '.png') }}" width="80" alt="QR">
            </div>
        @endif
        <div class="code">Código de verificación: {{ $certificate->code }}</div>
        <p class="footer">Escanee el QR o visite {{ $certificate->verificationUrl() }} para verificar la autenticidad de este documento.</p>

        {{-- Firmas de los responsables. --}}
        <table class="signatures">
            <tr>
                <td><div class="line">{{ $certificate->company_tutor_name }}<br><small>Tutor empresarial</small></div></td>
                <td><div class="line">{{ $certificate->academic_tutor_name }}<br><small>Tutor académico</small></div></td>
                <td><div class="line">{{ $certificate->issuer_name }}<br><small>{{ $certificate->issuer_position }}</small></div></td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
