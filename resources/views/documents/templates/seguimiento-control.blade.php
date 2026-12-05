{{-- Formato de seguimiento y control de la práctica. --}}
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8">@include('documents.templates.partials.style')</head>
<body>
{{-- Encabezado institucional del documento. --}}
<div class="page">
@include('documents.templates.partials.header', ['title' => 'Hoja de Seguimiento de Proceso de Formación Práctica en el Entorno Laboral Real', 'code' => $code])

{{-- Datos del estudiante y la empresa. --}}
<h3>DATOS DEL ESTUDIANTE</h3>
<table>
    <tr><td class="label">Apellidos y nombres</td><td>{{ $student->user->name }}</td></tr>
    <tr><td class="label">Carrera</td><td>{{ $student->career ?: '—' }}</td></tr>
    <tr><td class="label">Período</td><td>{{ $student->period ?: '—' }}</td></tr>
</table>

<h3>DATOS DE LA EMPRESA</h3>
<table>
    <tr><td class="label">Institución / empresa</td><td>{{ $company->name }}</td></tr>
    <tr><td class="label">Dirección</td><td>{{ $company->address ?: '—' }} · {{ $company->canton ?: '—' }}</td></tr>
    <tr><td class="label">Teléfono</td><td>{{ $company->phone ?: '—' }}</td></tr>
</table>

{{-- Datos adicionales y tutores. --}}
<h3>DATOS ADICIONALES</h3>
<table>
    <tr><td class="label">Nombre del tutor académico</td><td>{{ $academicTutor?->user?->name ?: '—' }}</td></tr>
    <tr><td class="label">Nombre del tutor empresarial</td><td>{{ $companyTutor?->displayName() ?: '—' }}</td></tr>
    <tr><td class="label">Fecha de inicio / fin</td><td>{{ $practice->start_date->format('d/m/Y') }} / {{ $practice->end_date->format('d/m/Y') }}</td></tr>
</table>

{{-- Visitas de seguimiento. --}}
<h3>VISITAS DE SEGUIMIENTO</h3>
<table>
    <thead><tr><th style="width: 8%;">N°</th><th style="width: 18%;">Fecha</th><th>Actividad realizada</th></tr></thead>
    <tbody>
    @forelse ($lines($input['visits']) as $index => $line)
        @php $parts = array_map('trim', explode('|', $line, 2)); @endphp
        <tr>
            <td class="center">{{ $index + 1 }}</td>
            <td>{{ $parts[0] ?? '—' }}</td>
            <td>{{ $parts[1] ?? ($parts[0] ?? '—') }}</td>
        </tr>
    @empty
        <tr><td colspan="3" class="center">No hay visitas registradas.</td></tr>
    @endforelse
    </tbody>
</table>

{{-- Firmas de los responsables. --}}
<table class="signatures">
    <tr>
        <td><div class="line">{{ $companyTutor?->displayName() ?? '—' }}<br><span class="small">Tutor empresarial</span></div></td>
        <td><div class="line">{{ $student->user->name }}<br><span class="small">Estudiante</span></div></td>
        <td><div class="line">{{ $academicTutor?->user?->name ?? '—' }}<br><span class="small">Tutor académico · C.C. {{ $academicTutor?->document_number ?: '—' }}</span></div></td>
    </tr>
</table>
</div>
</body>
</html>
