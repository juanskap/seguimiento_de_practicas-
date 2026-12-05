@extends('layouts.app')
{{-- Reportes e indicadores para administración y tutores académicos. --}}
@section('title', 'Reportes')
@section('content')
<h1 class="h3 mb-1">Reportes</h1>
<p class="text-muted mb-4">{{ $scope }}</p>

{{-- Totales generales. --}}
<div class="row g-3 mb-4">
    @foreach([
        ['Estudiantes', $totals['students']],
        ['Prácticas', $totals['practices']],
        ['Empresas', $totals['companies']],
        ['Certificados', $totals['certificates']],
        ['Certificados 96 h', $totals['certificates_96']],
        ['Certificados 144 h', $totals['certificates_144']],
        ['Horas aprobadas', $totals['approved_hours']],
        ['Avances pendientes', $totals['pending_advances']],
    ] as [$label, $value])
    <div class="col-md-4 col-lg-2">
        <div class="card h-100"><div class="card-body text-center">
            <div class="fs-4 fw-bold">{{ $value }}</div><small class="text-muted">{{ $label }}</small>
        </div></div>
    </div>
    @endforeach
</div>

{{-- Desglose por estado, empresa, mes y estudiantes. --}}
<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><h5 class="mb-0">Prácticas por estado</h5></div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    @foreach ($byStatus as $status => $total)
                        <tr><td class="text-capitalize">{{ $status }}</td><td class="text-end fw-bold">{{ $total }}</td></tr>
                    @endforeach
                    @if ($byStatus->isEmpty())<tr><td class="text-muted text-center">Sin datos</td></tr>@endif
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><h5 class="mb-0">Horas aprobadas por empresa</h5></div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    @foreach ($hoursByCompany as $row)
                        <tr><td>{{ $row->name }}</td><td class="text-end fw-bold">{{ $row->total }} h</td></tr>
                    @endforeach
                    @if ($hoursByCompany->isEmpty())<tr><td class="text-muted text-center">Sin datos</td></tr>@endif
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><h5 class="mb-0">Horas por mes</h5></div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    @foreach ($monthly as $row)
                        <tr><td>{{ $row->month }}</td><td class="text-end fw-bold">{{ $row->total }} h</td></tr>
                    @endforeach
                    @if ($monthly->isEmpty())<tr><td class="text-muted text-center">Sin datos</td></tr>@endif
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><h5 class="mb-0">Estudiantes con más horas</h5></div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    @foreach ($topStudents as $row)
                        <tr><td>{{ $row->name }}</td><td class="text-end fw-bold">{{ $row->total }} h</td></tr>
                    @endforeach
                    @if ($topStudents->isEmpty())<tr><td class="text-muted text-center">Sin datos</td></tr>@endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
