<!DOCTYPE html>
<html>
<head><meta charset="UTF-8">@include('documents.templates.partials.style')</head>
<body>
<div class="page">
@include('documents.templates.partials.header', ['title' => 'Checklist del Informe de Prácticas Preprofesionales', 'code' => $code])

<p><strong>Estudiante:</strong> {{ $student->user->name }} · <strong>Cédula:</strong> {{ $student->document_number }} ·
<strong>Carrera:</strong> {{ $student->career ?: '—' }} · <strong>Empresa:</strong> {{ $company->name }}</p>

<table>
    <thead><tr><th style="width: 8%;">N°</th><th>Documento</th><th class="center" style="width: 10%;">Cumple</th><th class="center" style="width: 10%;">No cumple</th></tr></thead>
    <tbody>
    @forelse ($requirements as $index => $requirement)
        <tr>
            <td class="center">{{ $index + 1 }}</td>
            <td>{{ $requirement->label }}</td>
            <td class="center">{{ $requirement->status === 'cumple' ? 'X' : '' }}</td>
            <td class="center">{{ $requirement->status === 'no_cumple' ? 'X' : '' }}</td>
        </tr>
    @empty
        <tr><td colspan="4" class="center">No hay requisitos registrados.</td></tr>
    @endforelse
    </tbody>
</table>

<p class="right"><strong>Total cumplidos:</strong> {{ $requirements->where('status', 'cumple')->count() }} de {{ $requirements->count() }}</p>

<table class="signatures">
    <tr>
        <td><div class="line">{{ $academicTutor?->user?->name ?? '—' }}<br><span class="small">Tutor académico</span></div></td>
        <td><div class="line">{{ $companyTutor?->displayName() ?? '—' }}<br><span class="small">Tutor empresarial</span></div></td>
        <td><div class="line">{{ $input['responsible'] ?? $institute['responsible'] }}<br><span class="small">{{ $institute['responsible_position'] }}</span></div></td>
    </tr>
</table>
</div>
</body>
</html>
