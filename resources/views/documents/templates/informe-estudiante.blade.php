{{-- Formato del informe final del estudiante. --}}
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8">@include('documents.templates.partials.style')</head>
<body>
{{-- Encabezado institucional del documento. --}}
<div class="page">
@include('documents.templates.partials.header', ['title' => 'Informe del Estudiante', 'code' => $code])

<p>Informe que presenta {{ $student->user->name }}, estudiante de la carrera de {{ $student->career ?: '—' }}, sobre las
actividades realizadas en la empresa <strong>{{ $company->name }}</strong>.</p>

{{-- Datos personales y de la práctica. --}}
<h3>DATOS PERSONALES</h3>
<table>
    <tr><td class="label">Nombres y apellidos</td><td>{{ $student->user->name }}</td></tr>
    <tr><td class="label">Cédula de identidad</td><td>{{ $student->document_number }}</td></tr>
    <tr><td class="label">Carrera</td><td>{{ $student->career ?: '—' }}</td></tr>
    <tr><td class="label">Lugar de prácticas</td><td>{{ $company->canton ?: $institute['city'] }}</td></tr>
    <tr><td class="label">Fecha de inicio / finalización</td><td>{{ $practice->start_date->format('d/m/Y') }} / {{ $practice->end_date->format('d/m/Y') }}</td></tr>
    <tr><td class="label">Horas de prácticas</td><td>{{ $practice->stages->sum('required_hours') }}</td></tr>
    <tr><td class="label">Supervisor empresarial</td><td>{{ $companyTutor?->displayName() ?: '—' }}</td></tr>
    <tr><td class="label">Tutor académico</td><td>{{ $academicTutor?->user?->name ?: '—' }}</td></tr>
</table>

{{-- Antecedentes. --}}
<h3>ANTECEDENTES</h3>
<p>El artículo 350 de la Constitución de la República establece que el sistema de educación superior tiene como finalidad
la formación académica y profesional con visión científica y humanista; la investigación, la innovación y la construcción
de soluciones para el país. El artículo 87 de la Ley Orgánica de Educación Superior determina como requisito previo a la
obtención del título la acreditación de servicios a la comunidad mediante prácticas preprofesionales debidamente
monitoreadas, en coordinación con empresas e instituciones relacionadas con la respectiva especialidad.</p>
<p>{{ $company->economic_activity ?: 'La empresa desarrolla actividades relacionadas con la especialidad del practicante.' }}</p>

{{-- Actividades realizadas por semana. --}}
<h3>ACTIVIDADES REALIZADAS</h3>
<table>
    <thead><tr><th style="width: 12%;">Semana</th><th style="width: 22%;">Período</th><th>Actividades desarrolladas</th></tr></thead>
    <tbody>
    @forelse ($weeks as $week)
        <tr>
            <td class="center">Semana {{ $week['number'] }}</td>
            <td>{{ $week['from'] }} al {{ $week['to'] }}</td>
            <td>{{ implode('; ', $week['activities']) ?: '—' }}</td>
        </tr>
    @empty
        <tr><td colspan="3" class="center">No hay avances aprobados registrados.</td></tr>
    @endforelse
    </tbody>
</table>

{{-- Conclusiones, recomendaciones y anexos. --}}
<h3>CONCLUSIONES</h3>
@foreach ($lines($input['conclusions']) as $item)<p>{{ $item }}</p>@endforeach

<h3>RECOMENDACIONES</h3>
@foreach ($lines($input['recommendations']) as $item)<p>{{ $item }}</p>@endforeach

<h3>ANEXOS</h3>
@foreach ($lines($input['annexes']) as $item)<p>{{ $item }}</p>@endforeach

<p class="right">{{ $institute['city'] }}, {{ $input['date'] }}</p>

{{-- Firmas de los responsables. --}}
<table class="signatures">
    <tr>
        <td><div class="line">{{ $student->user->name }}<br><span class="small">C.I. {{ $student->document_number }}<br>Estudiante</span></div></td>
        <td><div class="line">{{ $companyTutor?->displayName() ?? '—' }}<br><span class="small">Tutor empresarial</span></div></td>
        <td><div class="line">{{ $academicTutor?->user?->name ?? '—' }}<br><span class="small">Tutor académico</span></div></td>
    </tr>
</table>
</div>
</body>
</html>
