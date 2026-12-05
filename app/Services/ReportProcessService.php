<?php

namespace App\Services;

use App\Models\Practice;
use App\Models\PracticeRequirement;
use Illuminate\Support\Collection;

/**
 * Ordena y controla los 16 pasos del informe de prácticas.
 * Solo el primer requisito pendiente está habilitado; al aprobarlo se habilita el siguiente.
 */
class ReportProcessService
{
    // Devuelve los requisitos ordenados según el catálogo del informe.
    public function requirements(Practice $practice): Collection
    {
        $order = array_keys(PracticeRequirement::catalog());

        return $practice->requirements()
            ->get()
            ->sortBy(fn (PracticeRequirement $requirement) => array_search($requirement->key, $order, true))
            ->values();
    }

    // Primer requisito que aún no está cumplido (el paso actual).
    public function currentRequirement(Practice $practice): ?PracticeRequirement
    {
        return $this->requirements($practice)->first(
            fn (PracticeRequirement $requirement) => $requirement->status !== 'cumple'
        );
    }

    // Indica si el requisito es el paso habilitado actualmente.
    public function isRequirementUnlocked(Practice $practice, PracticeRequirement $requirement): bool
    {
        $current = $this->currentRequirement($practice);

        return $current && $current->id === $requirement->id;
    }

    // Indica si la plantilla corresponde al paso habilitado.
    public function isTemplateUnlocked(Practice $practice, string $type): bool
    {
        $key = PracticeRequirement::keyForTemplate($type);

        if ($key === null) {
            return true;
        }

        $current = $this->currentRequirement($practice);

        return $current?->key === $key;
    }

    // Arma la lista de pasos con su estado, número y acciones para la vista.
    public function steps(Practice $practice): Collection
    {
        $current = $this->currentRequirement($practice);
        $records = $practice->generatedDocuments()->get()->keyBy('type');

        return $this->requirements($practice)->map(function (PracticeRequirement $requirement, int $index) use ($current, $records, $practice) {
            $unlocked = $current?->id === $requirement->id;
            $type = $requirement->templateType();
            $record = $type ? $records->get($type) : null;

            if ($requirement->status === 'cumple') {
                $status = 'Aprobado';
                $badge = 'success';
            } elseif ($requirement->status === 'no_cumple') {
                $status = 'No cumple';
                $badge = 'danger';
            } elseif ($unlocked) {
                $status = 'En curso';
                $badge = 'primary';
            } else {
                $status = 'Bloqueado';
                $badge = 'secondary';
            }

            $approved = $requirement->status === 'cumple';
            $action = null;
            $viewAction = null;

            if ($unlocked || $approved) {
                $action = $requirement->requiresUpload()
                    ? route('practices.show', $practice) . '#adjuntos'
                    : route('generated.editor', [$practice, $type]);
            }

            if ($approved) {
                $viewAction = ($requirement->requiresUpload() || $requirement->document)
                    ? ($requirement->document ? route('documents.download', $requirement->document) : null)
                    : route('generated.preview', [$practice, $type]);
            }

            return [
                'number' => $index + 1,
                'requirement' => $requirement,
                'label' => $requirement->label,
                'source' => $requirement->sourceLabel(),
                'status' => $status,
                'badge' => $badge,
                'unlocked' => $unlocked,
                'approved' => $approved,
                'action' => $action,
                'view_action' => $viewAction,
                'document_status' => $record?->statusLabel(),
            ];
        });
    }

    // Sincroniza el requisito cuando el tutor aprueba o devuelve un documento.
    public function markTemplateResult(Practice $practice, string $type, bool $approved): void
    {
        $key = PracticeRequirement::keyForTemplate($type);

        if ($key === null) {
            return;
        }

        $requirement = $practice->requirements()->where('key', $key)->first();

        if (! $requirement) {
            return;
        }

        $requirement->update([
            'status' => $approved ? 'cumple' : 'pendiente',
            'notes' => null,
        ]);
    }
}
