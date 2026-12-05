<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Configura los periodos referenciales de tercero y cuarto semestre.
 * El periodo no bloquea la postulación; solo avisa si las fechas están fuera.
 */
class AcademicPeriodController extends Controller
{
    // Lista los periodos registrados y los activos por semestre.
    public function index()
    {
        $periods = AcademicPeriod::orderByDesc('start_date')->get();
        $active = $periods->where('is_active', true)->keyBy('semester');

        return view('academic_periods.index', compact('periods', 'active'));
    }

    // Registra un nuevo periodo y desactiva el anterior del mismo semestre.
    public function store(Request $request)
    {
        $data = $this->validatePeriod($request);

        DB::transaction(function () use ($data) {
            AcademicPeriod::where('semester', $data['semester'])
                ->where('is_active', true)
                ->update(['is_active' => false]);

            AcademicPeriod::create($data + ['is_active' => true]);
        });

        return redirect()->route('academic-periods.index')
            ->with('status', 'Periodo de referencia configurado. Se mostrará como aviso al postular.');
    }

    // Actualiza un periodo existente y controla cuál queda activo.
    public function update(Request $request, AcademicPeriod $academicPeriod)
    {
        $data = $this->validatePeriod($request);
        $activate = $request->boolean('is_active');

        DB::transaction(function () use ($data, $academicPeriod, $activate) {
            if ($activate) {
                AcademicPeriod::where('semester', $academicPeriod->semester)
                    ->where('is_active', true)
                    ->where('id', '!=', $academicPeriod->id)
                    ->update(['is_active' => false]);
            }

            $academicPeriod->update($data + ['is_active' => $activate]);
        });

        return redirect()->route('academic-periods.index')
            ->with('status', 'Periodo de prácticas actualizado.');
    }

    // Reglas de validación comunes para crear/editar el periodo.
    private function validatePeriod(Request $request): array
    {
        return $request->validate([
            'semester' => ['required', 'in:tercero,cuarto'],
            'label' => ['required', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'La fecha final debe ser igual o posterior a la inicial.',
        ]);
    }
}
