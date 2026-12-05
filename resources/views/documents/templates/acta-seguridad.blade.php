{{-- Formato del acta de seguridad y medios de protección. --}}
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8">@include('documents.templates.partials.style')</head>
<body>
{{-- Encabezado institucional del documento. --}}
<div class="page">
@include('documents.templates.partials.header', ['title' => 'Seguridad y Medios de Protección en la Formación Práctica en el Entorno Laboral Real', 'code' => $code])

<p>Siendo las <strong>{{ $input['time'] }}</strong> horas del día <strong>{{ $input['date'] }}</strong>, en las oficinas de
<strong>{{ $company->name }}</strong>, ubicadas en {{ $company->address ?: '—' }}, se reunieron
{{ $student->user->name }} de la carrera de {{ $student->career ?: '—' }} y
{{ $input['safety_responsible'] }}, responsable de la capacitación sobre seguridad, medios de protección y gestión
integral de riesgos, con el objeto de realizar las orientaciones necesarias para evitar accidentes, mitigar su efecto
y evitar el contacto con sustancias tóxicas o agentes patógenos durante la formación práctica.</p>

{{-- Hechos y checklist de seguridad. --}}
<h3>HECHOS</h3>
<p>Acreditadas las personalidades de los que intervienen, {{ $company->name }} procede a realizar la entrega de la
información sobre seguridad, medios de protección y gestión integral de riesgos:</p>

<table>
    <thead><tr><th style="width: 8%;">N°</th><th>DESCRIPCIÓN</th><th style="width: 7%;">SÍ</th><th style="width: 7%;">NO</th><th style="width: 25%;">OBSERVACIONES</th></tr></thead>
    <tbody>
    @foreach ([
        'Se indicó sobre los medios de protección y seguridad que dispone la empresa.',
        'Se dio a conocer el punto de encuentro en caso de emergencia.',
        'Se informó quién es el líder en caso de una emergencia.',
        'Se indicó qué accidentes pueden ocurrir y cómo mitigar el riesgo.',
        'Se indicó sobre los elementos de seguridad existentes en la empresa.',
        'Se indicó los lugares donde se restringe el ingreso.',
        'Se indicó el protocolo de evacuación en caso de emergencia.',
        'Se indicó sobre las salidas de emergencia.',
        'Se indicó el tipo de indumentaria requerida para las prácticas.',
    ] as $index => $item)
        <tr>
            <td class="center">{{ $index + 1 }}</td>
            <td>{{ $item }}</td>
            <td class="center">X</td>
            <td class="center">&nbsp;</td>
            <td>{{ $input['observations'] }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

{{-- Cierre y firmas del acta. --}}
<h3>CIERRE</h3>
<p>Para constancia de la lectura de la presente acta, se da por concluida, firmando por propia voluntad los que en ella intervinieron.</p>

<table class="signatures">
    <tr>
        <td><div class="line">{{ $student->user->name }}<br><span class="small">C.C. {{ $student->document_number }}<br>Estudiante</span></div></td>
        <td><div class="line">{{ $input['safety_responsible'] }}<br><span class="small">Responsable de capacitación<br>{{ $company->name }}</span></div></td>
        <td><div class="line">{{ $input['responsible'] ?? $institute['responsible'] }}<br><span class="small">{{ $institute['responsible_position'] }}<br>{{ strtoupper($institute['name']) }}</span></div></td>
    </tr>
</table>
</div>
</body>
</html>
