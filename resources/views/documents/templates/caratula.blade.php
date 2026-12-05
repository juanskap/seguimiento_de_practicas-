{{-- Formato de la carátula del informe de prácticas. --}}
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8">@include('documents.templates.partials.style')</head>
<body>
{{-- Encabezado institucional del documento. --}}
<div class="page">
@include('documents.templates.partials.header', ['title' => 'Informe de Prácticas Preprofesionales en el Entorno Laboral Real', 'code' => $code])

<p class="center"><strong>ENTIDAD FORMADORA:</strong> {{ $company->name }}</p>
<p class="center">{{ $input['responsible'] ?? $institute['responsible'] }}<br>
{{ $institute['responsible_position'] }}<br>{{ strtoupper($institute['name']) }}</p>

{{-- Datos del estudiante. --}}
<h3>DATOS DEL ESTUDIANTE</h3>
<table>
    <tr><td class="label">Apellidos y nombres</td><td>{{ $student->user->name }}</td></tr>
    <tr><td class="label">Cédula de identidad</td><td>{{ $student->document_number }}</td></tr>
    <tr><td class="label">Carrera</td><td>{{ $student->career ?: '—' }}</td></tr>
    <tr><td class="label">Período</td><td>{{ $student->period ?: '—' }}</td></tr>
    <tr><td class="label">Paralelo / semestre</td><td>{{ $student->parallel ?: '—' }} / {{ $student->cycle ?: '—' }}</td></tr>
    <tr><td class="label">Correo institucional</td><td>{{ $student->institutional_email ?: $student->user->email }}</td></tr>
</table>

{{-- Datos de la empresa y los tutores. --}}
<h3>DATOS DE LA EMPRESA</h3>
<table>
    <tr><td class="label">Institución / empresa</td><td>{{ $company->name }}</td></tr>
    <tr><td class="label">Dirección</td><td>{{ $company->address ?: '—' }} · {{ $company->canton ?: '—' }} · {{ $company->province ?: '—' }}</td></tr>
    <tr><td class="label">Teléfono / correo</td><td>{{ $company->phone ?: '—' }} / {{ $company->email ?: '—' }}</td></tr>
    <tr><td class="label">Tutor / supervisor empresarial</td><td>{{ $companyTutor?->displayName() ?: '—' }} · {{ $companyTutor?->position ?: '—' }}</td></tr>
    <tr><td class="label">Tutor académico</td><td>{{ $academicTutor?->user?->name ?: '—' }}</td></tr>
</table>

<p class="center">{{ $institute['city'] }}, {{ $input['date'] }}</p>
{{-- Firmas de los responsables. --}}
@include('documents.templates.partials.signatures')
</div>
</body>
</html>
