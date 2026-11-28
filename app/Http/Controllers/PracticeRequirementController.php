<?php

namespace App\Http\Controllers;

use App\Models\Practice;
use App\Models\PracticeRequirement;
use App\Services\ReportProcessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PracticeRequirementController extends Controller
{
    public function update(Request $request, Practice $practice, PracticeRequirement $requirement)
    {
        if ($requirement->practice_id !== $practice->id) {
            abort(404);
        }

        $user = Auth::user();
        $isAssignedAcademicTutor = $user->isAcademicTutor()
            && $practice->academic_tutor_id === $user->tutor?->id;

        if (! $user->isSystemAdmin() && ! $isAssignedAcademicTutor) {
            abort(403, 'Solo el tutor académico asignado puede marcar el checklist.');
        }

        if (! $user->isSystemAdmin()
            && ! app(ReportProcessService::class)->isRequirementUnlocked($practice, $requirement)) {
            abort(403, 'Este paso está bloqueado. Aprueba primero el paso anterior del informe.');
        }

        $data = $request->validate([
            'status' => ['required', 'in:pendiente,cumple,no_cumple'],
            'document_id' => ['nullable', 'exists:documents,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($data['status'] === 'cumple'
            && $requirement->requiresUpload()
            && empty($data['document_id'])) {
            return back()->withErrors(['error' => 'Este requisito necesita un archivo cargado antes de marcarlo como cumple.']);
        }

        if (! empty($data['document_id']) && ! $practice->documents()->where('id', $data['document_id'])->exists()) {
            $data['document_id'] = null;
        }

        $requirement->update($data);

        if ($type = $requirement->templateType()) {
            $record = $practice->generatedDocuments()->where('type', $type)->first();

            if ($record && ! $record->isApprovedForPrint()) {
                $record->update([
                    'status' => $data['status'] === 'cumple'
                        ? 'visto_bueno'
                        : ($data['status'] === 'no_cumple' ? 'observado' : 'borrador'),
                    'reviewed_by' => $data['status'] === 'cumple' ? Auth::id() : null,
                    'observations' => $data['status'] === 'no_cumple' ? 'Requisito observado en el checklist.' : null,
                ]);
            }
        }

        return back()->with('status', 'Paso actualizado. ' . ($data['status'] === 'cumple' ? 'El siguiente paso quedó habilitado.' : 'El paso sigue pendiente.'));
    }
}
