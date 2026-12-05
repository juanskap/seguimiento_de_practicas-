{{-- Encabezado común de los formatos institucionales. --}}
<div class="header">
    {{-- Logo de la institución. --}}
    @if (file_exists(public_path('images/logo-instituto.png')))
        @if ($forPdf ?? false)
            @if (file_exists(public_path('images/logo-instituto.jpg')))
                <img class="logo" src="{{ public_path('images/logo-instituto.jpg') }}" alt="Logo">
            @else
                <img class="logo" src="{{ public_path('images/logo-instituto.png') }}" alt="Logo">
            @endif
        @else
            <img class="logo" src="{{ asset('images/logo-instituto.png') }}" alt="Logo">
        @endif
    @endif
    {{-- Nombre y sede del instituto. --}}
    <div class="institute">{{ strtoupper($institute['name']) }}</div>
    <div class="sede">{{ $institute['sede'] }}</div>
</div>
{{-- Título y código del documento. --}}
<div class="title">{{ strtoupper($title) }}</div>
@if (! empty($code))
    <div class="code"><strong>Código:</strong> {{ $code }}</div>
@endif
