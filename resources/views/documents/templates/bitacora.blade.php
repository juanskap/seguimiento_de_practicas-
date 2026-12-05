{{-- Formato de la bitácora de avances del estudiante. --}}
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8">@include('documents.templates.partials.style')</head>
<body>
{{-- Encabezado institucional del documento. --}}
<div class="page">
@include('documents.templates.partials.header', ['title' => 'Bitácora del Estudiante · Formación Práctica en el Entorno Laboral Real', 'code' => $code])

{{-- Datos del estudiante, la empresa y los tutores. --}}
<table>
    <tr>
        <td class="label">Apellidos y nombres</td><td>{{ $student->user->name }}</td>
        <td class="label">Carrera</td><td>{{ $student->career ?: '—' }}</td>
        <td class="label">Período</td><td>{{ $student->period ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Empresa</td><td>{{ $company->name }}</td>
        <td class="label">Dirección</td><td>{{ $company->address ?: '—' }}</td>
        <td class="label">Cantón</td><td>{{ $company->canton ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Tutor académico</td><td>{{ $academicTutor?->user?->name ?: '—' }}</td>
        <td class="label">Tutor empresarial</td><td>{{ $companyTutor?->displayName() ?: '—' }}</td>
        <td class="label">Fechas</td><td>{{ $practice->start_date->format('d/m/Y') }} al {{ $practice->end_date->format('d/m/Y') }}</td>
    </tr>
</table>

{{-- Tabla de actividades y horas registradas. --}}
<table>
    <thead>
    <tr>
        <th style="width: 10%;">Fecha</th>
        <th>Actividades</th>
        <th style="width: 10%;">Ingreso</th>
        <th style="width: 10%;">Salida</th>
        <th style="width: 13%;">Firma practicante</th>
        <th style="width: 8%;">N° horas</th>
        <th style="width: 13%;">Firma tutor empresarial</th>
    </tr>
    </thead>
    <tbody>
    @forelse ($advances as $advance)
        <tr>
            <td>{{ $advance->date->format('d/m/Y') }}</td>
            <td>{{ $advance->activity }}</td>
            <td class="center">{{ $advance->entry_time ?: '—' }}</td>
            <td class="center">{{ $advance->exit_time ?: '—' }}</td>
            <td class="center">&nbsp;</td>
            <td class="center">{{ $advance->hours }}</td>
            <td class="center">&nbsp;</td>
        </tr>
    @empty
        <tr><td colspan="7" class="center">No hay avances registrados.</td></tr>
    @endforelse
    <tr>
        <td colspan="5" class="right"><strong>Total de horas</strong></td>
        <td class="center"><strong>{{ $advances->sum('hours') }}</strong></td>
        <td></td>
    </tr>
    </tbody>
</table>

<div class="note">Los espacios de firma quedan reservados para la revisión final del documento.</div>
</div>
</body>
</html>
