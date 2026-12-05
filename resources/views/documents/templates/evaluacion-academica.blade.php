{{-- Formato de evaluación de desempeño del tutor académico. --}}
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8">@include('documents.templates.partials.style')</head>
<body>
{{-- Encabezado institucional del documento. --}}
<div class="page">
@include('documents.templates.partials.header', ['title' => 'Evaluación de Desempeño por parte del Tutor Académico', 'code' => $code])

<p>Informe que presenta <strong>{{ $academicTutor?->user?->name ?: '—' }}</strong>, docente supervisor de la carrera de
{{ $student->career ?: '—' }}, sobre el desempeño realizado por el practicante en la empresa
<strong>{{ $company->name }}</strong>.</p>

{{-- Datos informativos de la evaluación. --}}
<h3>DATOS INFORMATIVOS</h3>
<table>
    <tr><td class="label">Nombre del practicante</td><td>{{ $student->user->name }}</td></tr>
    <tr><td class="label">Cédula de identidad</td><td>{{ $student->document_number }}</td></tr>
    <tr><td class="label">Nombre del supervisor docente</td><td>{{ $academicTutor?->user?->name ?: '—' }}</td></tr>
    <tr><td class="label">Nombre del supervisor empresarial</td><td>{{ $companyTutor?->displayName() ?: '—' }}</td></tr>
    <tr><td class="label">Fechas de supervisión</td><td>{{ implode(', ', $lines($input['supervision_dates'])) ?: '—' }}</td></tr>
    <tr><td class="label">Fecha de inicio / terminación</td><td>{{ $practice->start_date->format('d/m/Y') }} / {{ $practice->end_date->format('d/m/Y') }}</td></tr>
    <tr><td class="label">Horas efectivas totales de práctica</td><td>{{ $practice->stages->sum('required_hours') }}</td></tr>
</table>

{{-- Antecedentes y objetivos. --}}
<h3>ANTECEDENTES</h3>
<p>El artículo 87 de la Ley Orgánica de Educación Superior determina como requisito previo a la obtención del título que
los y las estudiantes deberán acreditar servicios a la comunidad mediante prácticas o pasantías preprofesionales,
debidamente monitoreadas, en los campos de su especialidad. El Reglamento respectivo dispone que todas las prácticas
deben ser planificadas, monitoreadas y evaluadas por un tutor académico de la IES, en coordinación con un responsable
de la institución receptora.</p>

<h3>OBJETIVOS</h3>
<p>Realizar el seguimiento y control de las actividades del practicante de la carrera
{{ $student->career ?: '—' }} en la empresa {{ $company->name }}, verificando el cumplimiento del plan de aprendizaje
y fortaleciendo el vínculo con el supervisor empresarial para beneficio del proceso de formación.</p>

{{-- Actividades desarrolladas. --}}
<h3>ACTIVIDADES DESARROLLADAS</h3>
<ul>
@foreach ($lines($input['activities']) as $item)
    <li>{{ $item }}</li>
@endforeach
</ul>

{{-- Criterios de desempeño por área. --}}
<h3>RESUMEN DE DESEMPEÑO</h3>
<p class="small">Nomenclatura: Excelente E = 0,50 · Muy Bueno MB = 0,45 · Bueno B = 0,40 · Aprobado A = 0,35 · Reprobado R = 0,30</p>

@foreach ([
    'Responsabilidad y cumplimiento de actividades' => [
        'Asume con responsabilidad su práctica y acepta sugerencias',
        'El cumplimiento del horario acordado en la planificación',
        'Trata a las personas con igualdad y sin prejuicios',
        'Colabora en otras actividades programadas',
        'Sobre el uso de terminología, expresión oral y escrita',
    ],
    'Área cognoscitiva' => [
        'Capacidad para identificar y definir problemas',
        'Aplica sus conocimientos para resolver problemas',
        'Capacidad para seleccionar procedimientos válidos',
        'Capacidad para interpretar y procesar información',
        'Conocimientos para el uso de métodos y técnicas',
    ],
    'Habilidades y destrezas' => [
        'Posee destreza en el manejo de equipos',
        'Precisión y cumplimiento en las labores designadas',
        'Planifica y desarrolla las actividades ordenadamente',
        'Domina operaciones y procesos tecnológicos',
        'Es original y creativo en el desarrollo del trabajo',
    ],
    'Área actitudinal' => [
        'Su capacidad de interrelación',
        'La puntualidad en la presentación de trabajos',
        'Su capacidad de trabajo en equipo',
        'La ética en el desempeño de sus labores',
        'La responsabilidad y cumplimiento de su trabajo',
    ],
] as $area => $criteria)
    <table>
        <thead><tr><th>{{ $area }}</th><th class="center">0,50</th><th class="center">0,45</th><th class="center">0,40</th><th class="center">0,35</th><th class="center">0,30</th></tr></thead>
        <tbody>
        @foreach ($criteria as $criterion)
            <tr>
                <td>{{ $criterion }}</td>
                @for ($i = 0; $i < 5; $i++)
                    <td class="center">{{ $i === 0 ? 'X' : '' }}</td>
                @endfor
            </tr>
        @endforeach
        <tr><td><strong>Subtotal</strong></td><td colspan="4"></td><td class="center"><strong>2,50</strong></td></tr>
        </tbody>
    </table>
@endforeach

{{-- Calificación final y firmas. --}}
<p><strong>CALIFICACIÓN FINAL:</strong> 10,00 / 10,00</p>

@include('documents.templates.partials.signatures')
</div>
</body>
</html>
