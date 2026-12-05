{{-- Formato del plan de aprendizaje y rotación. --}}
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8">@include('documents.templates.partials.style')</head>
<body>
{{-- Encabezado institucional del documento. --}}
<div class="page">
@include('documents.templates.partials.header', ['title' => 'Plan de Aprendizaje Práctico y de Rotación', 'code' => $code])

<p class="center"><strong>DATOS GENERALES</strong></p>

{{-- Datos del estudiante. --}}
<h3>DATOS DEL ESTUDIANTE</h3>
<table>
    <tr><td class="label">Apellidos y nombres</td><td>{{ $student->user->name }}</td><td class="label">Período</td><td>{{ $student->period ?: '—' }}</td></tr>
    <tr><td class="label">Carrera</td><td>{{ $student->career ?: '—' }}</td><td class="label">Paralelo</td><td>{{ $student->parallel ?: '—' }}</td></tr>
    <tr><td class="label">Semestre</td><td>{{ $student->cycle ?: '—' }}</td><td class="label">Correo institucional</td><td>{{ $student->institutional_email ?: $student->user->email }}</td></tr>
    <tr><td class="label">Tutor académico</td><td colspan="3">{{ $academicTutor?->user?->name ?: '—' }}</td></tr>
</table>

{{-- Datos de la empresa y la práctica. --}}
<h3>DATOS DE LA EMPRESA</h3>
<table>
    <tr><td class="label">Institución / empresa</td><td>{{ $company->name }}</td><td class="label">Actividad económica</td><td>{{ $company->economic_activity ?: '—' }}</td></tr>
    <tr><td class="label">Dirección</td><td>{{ $company->address ?: '—' }}</td><td class="label">Teléfono / celular</td><td>{{ $company->phone ?: '—' }}</td></tr>
    <tr><td class="label">Cantón</td><td>{{ $company->canton ?: '—' }}</td><td class="label">Provincia</td><td>{{ $company->province ?: '—' }}</td></tr>
    <tr><td class="label">Tutor empresarial</td><td>{{ $companyTutor?->displayName() ?: '—' }}</td><td class="label">Cargo / correo</td><td>{{ $companyTutor?->position ?: '—' }} / {{ $companyTutor?->email ?: $company->email ?: '—' }}</td></tr>
    <tr><td class="label">Número de horas</td><td>{{ $practice->stages->sum('required_hours') }}</td><td class="label">Horario</td><td>{{ $practice->schedule_entry ?: '—' }} a {{ $practice->schedule_exit ?: '—' }}</td></tr>
    <tr><td class="label">Fecha de inicio</td><td>{{ $practice->start_date->format('d/m/Y') }}</td><td class="label">Fecha de finalización</td><td>{{ $practice->end_date->format('d/m/Y') }}</td></tr>
</table>

{{-- Actividades y proyectos por semana. --}}
<h3>DESCRIPCIÓN DE ACTIVIDADES Y/O PROYECTOS EJECUTADOS</h3>
<table>
    <thead><tr><th style="width: 8%;">Semana</th><th style="width: 18%;">Desde</th><th style="width: 18%;">Hasta</th><th>Actividades y/o proyectos efectuados</th></tr></thead>
    <tbody>
    @forelse ($weeks as $week)
        <tr>
            <td class="center">{{ $week['number'] }}</td>
            <td>{{ $week['from'] }}</td>
            <td>{{ $week['to'] }}</td>
            <td>{{ implode('; ', $week['activities']) ?: 'Actividades registradas en la bitácora.' }}</td>
        </tr>
    @empty
        <tr><td colspan="4" class="center">No hay avances aprobados registrados.</td></tr>
    @endforelse
    </tbody>
</table>

{{-- Evaluación de competencias. --}}
<h3>EVALUACIÓN DE LOS RESULTADOS</h3>
<p>Escala de valoración: INSUFICIENTE (1) · SATISFACTORIO (2) · BUENA (3) · MUY BUENA (4) · EXCELENTE (5)</p>
<table>
    <thead><tr><th>Competencias específicas de la carrera {{ $student->career ?: '' }}</th><th class="center" style="width: 8%;">1</th><th class="center" style="width: 8%;">2</th><th class="center" style="width: 8%;">3</th><th class="center" style="width: 8%;">4</th><th class="center" style="width: 8%;">5</th></tr></thead>
    <tbody>
    @foreach ($lines($input['competencies']) as $index => $item)
        <tr>
            <td>{{ $item }}</td>
            @for ($i = 1; $i <= 5; $i++)
                <td class="center">{{ $i === 5 ? 'X' : '' }}</td>
            @endfor
        </tr>
    @endforeach
    </tbody>
</table>

{{-- Resultados observados y firmas. --}}
<p class="note"><strong>Resultados observados:</strong> {{ implode('; ', $lines($input['evaluation'])) }}</p>

@include('documents.templates.partials.signatures')
</div>
</body>
</html>
