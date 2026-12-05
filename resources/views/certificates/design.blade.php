{{-- Diseño alternativo del certificado para generar el PDF. --}}
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
{{-- Propuesta de diseño: mantiene el contenido oficial y cambia solo la presentación. --}}
<style>
    @page { margin: 0; }
    body {
        font-family: DejaVu Sans, sans-serif;
        margin: 0;
        color: #1f2937;
        background: #ffffff;
    }
    .sheet {
        width: 297mm;
        height: 210mm;
        box-sizing: border-box;
        padding: 10mm;
    }
    .outer {
        border: 2px solid #0f3d3e;
        height: 100%;
        box-sizing: border-box;
        padding: 5mm;
        position: relative;
    }
    .inner {
        border: 1px solid #c8a45c;
        height: 100%;
        box-sizing: border-box;
        padding: 7mm 10mm;
        text-align: center;
    }
    .corner {
        position: absolute;
        width: 14mm;
        height: 14mm;
        border-color: #c8a45c;
        border-style: solid;
    }
    .corner.tl { top: 3mm; left: 3mm; border-width: 2px 0 0 2px; }
    .corner.tr { top: 3mm; right: 3mm; border-width: 2px 2px 0 0; }
    .corner.bl { bottom: 3mm; left: 3mm; border-width: 0 0 2px 2px; }
    .corner.br { bottom: 3mm; right: 3mm; border-width: 0 2px 2px 0; }
    .logo { max-height: 17mm; max-width: 32mm; }
    .institute {
        font-size: 13px;
        font-weight: bold;
        letter-spacing: 1.4px;
        color: #0f3d3e;
        margin: 0;
        line-height: 1.3;
    }
    .sede { font-size: 8px; color: #6b7280; margin-top: 2px; }
    .side {
        font-size: 8px;
        letter-spacing: 1px;
        color: #0f3d3e;
        line-height: 1.5;
        text-transform: uppercase;
    }
    .rule {
        border-top: 1px solid #c8a45c;
        margin: 5mm 0 4mm;
    }
    .title {
        font-family: DejaVu Serif, serif;
        font-size: 20px;
        letter-spacing: 3px;
        color: #0f3d3e;
        margin-bottom: 2mm;
    }
    .subtitle {
        font-size: 10px;
        letter-spacing: 2px;
        color: #9a7b32;
        text-transform: uppercase;
        margin-bottom: 5mm;
    }
    p.text {
        font-size: 10px;
        line-height: 1.55;
        margin: 3mm 8mm;
        text-align: justify;
    }
    .name {
        font-family: DejaVu Serif, serif;
        font-size: 22px;
        font-weight: bold;
        color: #111827;
        margin: 5mm 0;
        border-bottom: 1px solid #d1d5db;
        display: inline-block;
        padding-bottom: 2mm;
    }
    .details {
        width: 100%;
        border-collapse: collapse;
        font-size: 9px;
        margin-top: 4mm;
    }
    .details td {
        border: 1px solid #e5e7eb;
        padding: 3px 6px;
        text-align: left;
    }
    .details td.label {
        background: #f3f6f5;
        color: #0f3d3e;
        font-weight: bold;
        width: 18%;
    }
    .details td.value { width: 32%; }
    .footer {
        width: 100%;
        border-collapse: collapse;
        margin-top: 6mm;
        font-size: 8px;
    }
    .footer td { vertical-align: top; }
    .qr { text-align: center; width: 24%; }
    .qr img { width: 24mm; height: 24mm; }
    .code {
        font-family: monospace;
        font-size: 8px;
        background: #f3f6f5;
        border: 1px solid #d1d5db;
        padding: 2px 5px;
        margin-top: 2mm;
        color: #0f3d3e;
    }
    .verify { font-size: 7px; color: #6b7280; line-height: 1.4; margin-top: 2mm; word-wrap: break-word; }
    .signatures { width: 100%; border-collapse: collapse; }
    .signatures td { width: 33.33%; text-align: center; padding: 0 5mm; }
    .sign-line { border-top: 1px solid #374151; padding-top: 5mm; }
    .sign-name { font-weight: bold; font-size: 9px; color: #111827; }
    .sign-role { font-size: 7px; color: #6b7280; margin-top: 1mm; }
</style>
</head>
<body>
{{-- Hoja del certificado con marco decorativo. --}}
<div class="sheet">
    <div class="outer">
        <span class="corner tl"></span><span class="corner tr"></span>
        <span class="corner bl"></span><span class="corner br"></span>
        <div class="inner">
            {{-- Encabezado con logo e institución. --}}
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
                <tr>
                    <td width="25%" align="left" valign="middle">
                        @if (file_exists(public_path('images/logo-instituto.jpg')))
                            <img class="logo" src="{{ public_path('images/logo-instituto.jpg') }}" alt="Logo">
                        @elseif (file_exists(public_path('images/logo-instituto.png')))
                            <img class="logo" src="{{ public_path('images/logo-instituto.png') }}" alt="Logo">
                        @endif
                    </td>
                    <td align="center" valign="middle">
                        <p class="institute">{{ strtoupper($certificate->institute_name) }}</p>
                        <div class="sede">Sede Guaranda · Infraestructura 2 · Unidad Educativa 23 de Abril</div>
                    </td>
                    <td width="25%" align="right" valign="middle">
                        <div class="side">Formación<br>práctica</div>
                    </td>
                </tr>
            </table>

            <div class="rule"></div>
            <div class="title">CERTIFICADO DE FINALIZACIÓN</div>
            <div class="subtitle">{{ $certificate->stageLabel() }} · {{ $certificate->hoursLabel() }}</div>

            <p class="text">{{ $certificate->institute_text }}</p>

            <div class="name">{{ $certificate->student_name }}</div>

            <p class="text">
                Identificado con documento N° {{ $certificate->student_document }}, de la carrera
                {{ $certificate->career }}, ha cumplido satisfactoriamente
                {{ $certificate->stagePhrase() }} del proceso de formación práctica en
                <strong>{{ $certificate->company_name }}</strong>, en el puesto de {{ $certificate->position }},
                durante el periodo del {{ $certificate->start_date?->format('d/m/Y') }} al
                {{ $certificate->end_date?->format('d/m/Y') }}, con un total de
                <strong>{{ $certificate->hoursLabel() }}</strong>.
            </p>

            {{-- Datos de la práctica y del certificado. --}}
            <table class="details">
                <tr>
                    <td class="label">Empresa</td><td class="value">{{ $certificate->company_name }}</td>
                    <td class="label">Puesto</td><td class="value">{{ $certificate->position }}</td>
                </tr>
                <tr>
                    <td class="label">Inicio</td><td class="value">{{ $certificate->start_date?->format('d/m/Y') }}</td>
                    <td class="label">Final</td><td class="value">{{ $certificate->end_date?->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Horas</td><td class="value">{{ $certificate->hoursLabel() }}</td>
                    <td class="label">Emisión</td><td class="value">{{ $certificate->issued_at->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Tutor académico</td><td class="value">{{ $certificate->academic_tutor_name }}</td>
                    <td class="label">Tutor empresarial</td><td class="value">{{ $certificate->company_tutor_name }}</td>
                </tr>
            </table>

            {{-- Código, QR y firmas. --}}
            <table class="footer">
                <tr>
                    <td class="qr">
                        @if (Storage::disk('public')->exists("certificates/{$certificate->code}.png"))
                            <img src="{{ storage_path('app/public/certificates/' . $certificate->code . '.png') }}" alt="QR">
                        @endif
                        <div class="code">{{ $certificate->code }}</div>
                        <div class="verify">{{ $certificate->verificationUrl() }}</div>
                    </td>
                    <td>
                        <table class="signatures">
                            <tr>
                                <td>
                                    <div class="sign-line">
                                        <div class="sign-name">{{ $certificate->company_tutor_name }}</div>
                                        <div class="sign-role">Tutor empresarial</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="sign-line">
                                        <div class="sign-name">{{ $certificate->academic_tutor_name }}</div>
                                        <div class="sign-role">Tutor académico</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="sign-line">
                                        <div class="sign-name">{{ $certificate->issuer_name }}</div>
                                        <div class="sign-role">{{ $certificate->issuer_position }}</div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
</body>
</html>
