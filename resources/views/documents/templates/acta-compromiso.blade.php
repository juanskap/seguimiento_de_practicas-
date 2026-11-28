<!DOCTYPE html>
<html>
<head><meta charset="UTF-8">@include('documents.templates.partials.style')</head>
<body>
<div class="page">
@include('documents.templates.partials.header', ['title' => 'Acta de Compromiso para Ejecución de Prácticas Preprofesionales', 'code' => $code])

<p class="center">{{ $institute['city'] }}, {{ $input['date'] }}</p>

<p>Yo, <strong>{{ $student->user->name }}</strong>, estudiante de {{ $student->cycle ?: 'la carrera' }}, carrera
{{ $student->career ?: '—' }}, con número de cédula <strong>{{ $student->document_number }}</strong>, me comprometo a
cumplir con lo dispuesto en el Reglamento de Prácticas Preprofesionales de la Institución y a acatar las disposiciones
y normas internas de la empresa <strong>{{ $company->name }}</strong> asignada para mis labores. En caso de no acatar
lo dispuesto, me sujeto a las sanciones establecidas en el reglamento institucional, que son de mi total conocimiento.</p>

<p>Atentamente,</p>

<table class="signatures">
    <tr>
        <td><div class="line">{{ $student->user->name }}<br><span class="small">C.C. {{ $student->document_number }}<br>Estudiante</span></div></td>
        <td><div class="line">{{ $companyTutor?->displayName() ?? '—' }}<br><span class="small">Tutor / supervisor empresarial</span></div></td>
        <td><div class="line">{{ $academicTutor?->user?->name ?? '—' }}<br><span class="small">Tutor académico</span></div></td>
    </tr>
</table>
</div>
</body>
</html>
