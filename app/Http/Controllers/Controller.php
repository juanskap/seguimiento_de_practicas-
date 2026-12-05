<?php

namespace App\Http\Controllers;

use App\Models\Practice;
use App\Models\PracticeRequirement;
use App\Services\ReportProcessService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador base de la aplicación.
 * Reúne utilidades compartidas por los demás controladores.
 */
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * Bloquea los documentos del informe que no corresponden al paso actual.
     * La carátula y el checklist final son complementarios y no bloquean el avance.
     */
    protected function ensureCurrentStep(Practice $practice, string $type): void
    {
        if (Auth::user()->isAdmin()) {
            return;
        }

        $key = PracticeRequirement::keyForTemplate($type);

        if ($key === null) {
            return;
        }

        $requirement = $practice->requirements()->where('key', $key)->first();

        if ($requirement?->status === 'cumple') {
            return;
        }

        $current = app(ReportProcessService::class)->currentRequirement($practice);

        if (! $current || $current->key !== $key) {
            abort(403, 'Completa y haz aprobar el paso anterior del informe antes de continuar.');
        }
    }
}
