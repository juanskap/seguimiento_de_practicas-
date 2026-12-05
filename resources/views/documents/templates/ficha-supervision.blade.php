{{-- Formato de ficha de supervisión del estudiante. --}}
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8">@include('documents.templates.partials.style')</head>
<body>
{{-- Encabezado institucional del documento. --}}
<div class="page">
@include('documents.templates.partials.header', ['title' => 'Ficha de Supervisión del Estudiante', 'code' => $code])

<p><strong>FECHA DE SUPERVISIÓN:</strong> {{ $institute['city'] }}, {{ $input['date'] }}</p>

{{-- Datos de la empresa y la práctica. --}}
<table>
    <tr><td class="label">Nombre de la empresa u organización</td><td>{{ $company->name }}</td></tr>
    <tr><td class="label">Nombre del gerente o propietario</td><td>{{ $company->legal_representative ?: ($companyTutor?->displayName() ?: '—') }}</td></tr>
    <tr><td class="label">Dirección</td><td>{{ $company->address ?: '—' }}</td></tr>
    <tr><td class="label">Teléfono / correo electrónico</td><td>{{ $company->phone ?: '—' }} / {{ $company->email ?: '—' }}</td></tr>
    <tr><td class="label">Apellidos y nombres del practicante</td><td>{{ $student->user->name }}</td></tr>
    <tr><td class="label">Especialidad</td><td>{{ $student->career ?: '—' }}</td></tr>
    <tr><td class="label">Fecha de inicio de la práctica</td><td>{{ $practice->start_date->format('d/m/Y') }}</td></tr>
    <tr><td class="label">Días laborados desde el inicio</td><td>{{ $input['days_worked'] }}</td></tr>
    <tr><td class="label">Total de horas prácticas a la fecha</td><td>{{ $input['hours_to_date'] }}</td></tr>
</table>

{{-- Demostraciones observadas y valoración. --}}
<h3>DEMOSTRACIONES OBSERVADAS</h3>
<table>
    <thead><tr><th>Demostración</th><th class="center">Insuficiente (1)</th><th class="center">Satisfactorio (2)</th><th class="center">Buena (3)</th><th class="center">Muy buena (4)</th><th class="center">Excelente (5)</th></tr></thead>
    <tbody>
    @foreach ([
        'Asistencia', 'Puntualidad', 'Aseo', 'Organización', 'Responsabilidad',
        'Cumplimiento de las normas de seguridad', 'Comportamiento', 'Destrezas',
        'Iniciativa', 'Conocimientos de herramientas informáticas',
        'Manejo de herramientas', 'Creatividad', 'Cooperación', 'Relaciones humanas',
    ] as $item)
        <tr>
            <td>{{ $item }}</td>
            @for ($i = 1; $i <= 5; $i++)
                <td class="center">{{ $i === 5 ? 'X' : '' }}</td>
            @endfor
        </tr>
    @endforeach
    <tr><td><strong>Total</strong></td><td colspan="4"></td><td class="center"><strong>{{ $input['qualitative'] }}</strong></td></tr>
    </tbody>
</table>

{{-- Calificación cualitativa, sugerencias y firmas. --}}
<p><strong>CALIFICACIÓN CUALITATIVA:</strong> {{ $input['qualitative'] }}</p>
<p><strong>Sugerencias:</strong> {{ $input['suggestions'] }}</p>

@include('documents.templates.partials.signatures')
</div>
</body>
</html>
