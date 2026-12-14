<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\GeneratedDocument;
use App\Models\Practice;
use App\Models\PracticeRequirement;
use App\Services\CertificateService;
use App\Services\DocumentGenerationService;
use App\Services\ReportProcessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Documentos generados desde las 10 plantillas del informe.
 * Gestiona vista previa, edición, revisión del tutor, observaciones del
 * coordinador, carga del firmado y aprobación de impresión (que genera certificados).
 */
class GeneratedDocumentController extends Controller
{
    // Servicios de generación de documentos y de certificados.
    public function __construct(
        private DocumentGenerationService $documents,
        private CertificateService $certificates
    ) {
    }

    // Listado de los 10 documentos con su estado y el paso actual del informe.
    public function index(Practice $practice)
    {
        $this->authorizePractice($practice);

        $this->ensureRecords($practice);

        $templates = DocumentGenerationService::templates();
        $records = $practice->generatedDocuments()->get()->keyBy('type');
        $ready = $practice->generatedDocumentsReady() && $practice->checklistComplete();
        $currentRequirement = app(ReportProcessService::class)->currentRequirement($practice);

        return view('documents.generated.index', compact(
            'practice', 'templates', 'records', 'ready', 'currentRequirement'
        ));
    }

    // Formulario de un documento; el tutor lo ve en modo revisión.
    public function form(Practice $practice, string $type)
    {
        $this->authorizePractice($practice);
        $this->ensureType($type);
        $this->ensureCurrentStep($practice, $type);

        $record = $this->record($practice, $type);
        $fields = DocumentGenerationService::templates()[$type]['fields'];
        $defaults = $this->values($practice, $type, $record);
        $reviewMode = Auth::user()->isAcademicTutor()
            && $this->isAssignedAcademicTutor($practice)
            && $record->status === 'en_revision';

        $editorUrl = route('generated.editor', [$practice, $type]);

        return view('documents.generated.form', compact(
            'practice', 'type', 'fields', 'defaults', 'record', 'reviewMode', 'editorUrl'
        ));
    }

    // Guarda el borrador y regenera el Word.
    public function save(Request $request, Practice $practice, string $type)
    {
        $this->authorizeEdit($practice);
        $this->ensureType($type);
        $this->ensureCurrentStep($practice, $type);

        $record = $this->record($practice, $type);
        $this->ensureEditable($record);

        $data = array_merge($record->data ?? [], $this->validateInput($request, $type));
        $record->update([
            'data' => $data,
            'status' => $record->status === 'observado' ? 'borrador' : $record->status,
        ]);
        $this->documents->regenerateFile($practice, $type, $record, $this->values($practice, $type, $record));

        return back()->with('status', 'Borrador guardado y Word actualizado correctamente.');
    }

    // Envía el documento al tutor académico para su revisión.
    public function submit(Request $request, Practice $practice, string $type)
    {
        $this->authorizeEdit($practice);
        $this->ensureType($type);
        $this->ensureCurrentStep($practice, $type);

        $record = $this->record($practice, $type);
        $this->ensureEditable($record);

        $data = array_merge($record->data ?? [], $this->validateInput($request, $type));
        $record->update([
            'data' => $data,
            'status' => 'en_revision',
            'submitted_by' => Auth::id(),
            'reviewed_by' => null,
            'observations' => null,
            'flagged_text' => null,
            'coordinator_observations' => null,
            'observed_by' => null,
            'observed_at' => null,
        ]);
        $this->documents->editorFile($practice, $type, $record, $this->values($practice, $type, $record));

        return redirect()->route('generated.index', $practice)
            ->with('status', 'Documento enviado al tutor académico para su revisión.');
    }

    // El tutor da visto bueno o devuelve el documento con observaciones.
    public function review(Request $request, Practice $practice, string $type)
    {
        $this->authorizeAcademicTutor($practice);
        $this->ensureType($type);
        $this->ensureCurrentStep($practice, $type);

        $record = $this->record($practice, $type);

        if ($record->status !== 'en_revision') {
            abort(403, 'Este documento no está pendiente de revisión.');
        }

        $data = $request->validate([
            'decision' => ['required', 'in:observado,visto_bueno'],
            'observations' => ['nullable', 'string', 'max:2000', 'required_if:decision,observado'],
            'flagged_text' => ['nullable', 'string', 'max:2000'],
            'annotations' => ['nullable', 'string', 'max:2000'],
        ], [
            'observations.required_if' => 'Escribe las observaciones para devolver el documento.',
        ]);

        $record->update([
            'status' => $data['decision'],
            'observations' => $data['observations'] ?? null,
            'flagged_text' => $data['flagged_text'] ?? null,
            'annotations' => $data['annotations'] ?? null,
            'reviewed_by' => Auth::id(),
        ]);

        app(ReportProcessService::class)->markTemplateResult(
            $practice,
            $type,
            $data['decision'] === 'visto_bueno'
        );

        return redirect()->route('generated.index', $practice)
            ->with('status', $data['decision'] === 'visto_bueno'
                ? 'Visto bueno registrado. El siguiente paso del informe quedó habilitado.'
                : 'Documento devuelto al estudiante con observaciones.');
    }

    // Observación del coordinador sobre un documento con visto bueno.
    public function observe(Request $request, Practice $practice, string $type)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403, 'Solo el coordinador puede observar los documentos en esta etapa.');
        }

        $this->ensureType($type);

        $record = $this->record($practice, $type);

        if ($record->isApprovedForPrint() || $practice->print_approved_at) {
            abort(403, 'La impresión de esta práctica ya fue aprobada.');
        }

        if ($record->status !== 'visto_bueno') {
            abort(403, 'El coordinador solo puede observar documentos con visto bueno del tutor.');
        }

        $data = $request->validate([
            'decision' => ['required', 'in:keep,return'],
            'flagged_text' => ['nullable', 'string', 'max:1000'],
            'coordinator_observations' => ['nullable', 'string', 'max:2000'],
        ]);

        $flagged = trim((string) ($data['flagged_text'] ?? ''));
        $observations = trim((string) ($data['coordinator_observations'] ?? ''));

        if ($flagged === '' && $observations === '') {
            return back()->withErrors(['error' => 'Marca un texto o escribe una observación para continuar.']);
        }

        $record->update([
            'status' => $data['decision'] === 'return' ? 'observado' : 'visto_bueno',
            'flagged_text' => $flagged !== '' ? $flagged : null,
            'coordinator_observations' => $observations !== '' ? $observations : null,
            'observed_by' => Auth::id(),
            'observed_at' => now(),
            'reviewed_by' => $data['decision'] === 'return' ? null : $record->reviewed_by,
        ]);

        app(ReportProcessService::class)->markTemplateResult(
            $practice,
            $type,
            $data['decision'] !== 'return'
        );

        return redirect()->route('generated.index', $practice)
            ->with('status', $data['decision'] === 'return'
                ? 'Documento devuelto al estudiante con las observaciones del coordinador.'
                : 'Observación del coordinador guardada. El documento sigue con visto bueno.');
    }

    /**
     * El estudiante sube la foto o el escaneado del documento ya firmado.
     * Solo se permite después de que el tutor devolvió el Word con observaciones.
     * Al subirlo, el paso queda aprobado automáticamente.
     */
    public function uploadSigned(Request $request, Practice $practice, string $type)
    {
        $this->authorizeEdit($practice);
        $this->ensureType($type);
        $this->ensureCurrentStep($practice, $type);

        $key = PracticeRequirement::keyForTemplate($type);

        if ($key === null) {
            abort(404, 'Este documento no tiene un paso del checklist asociado.');
        }

        $requirement = $practice->requirements()->where('key', $key)->firstOrFail();

        if (! $requirement->requiresSignedScan()) {
            abort(404, 'Este documento no requiere una versión firmada.');
        }

        $record = $this->record($practice, $type);

        if ($record->status !== 'observado') {
            abort(403, 'El tutor debe devolver el documento con observaciones antes de subir la versión firmada.');
        }

        $data = $request->validate([
            'file' => ['required', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png'],
        ], [
            'file.mimes' => 'Sube una foto o un escaneado en PDF, JPG o PNG.',
            'file.max' => 'El archivo no puede superar los 5 MB.',
        ]);

        $file = $request->file('file');
        $path = $file->store("practices/{$practice->id}/documents", 'public');

        DB::transaction(function () use ($practice, $requirement, $record, $file, $path, $data) {
            $previous = $requirement->document;

            $document = Document::create([
                'practice_id' => $practice->id,
                'uploaded_by' => Auth::id(),
                'type' => $requirement->key,
                'title' => $requirement->label . ' (firmado)',
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size_bytes' => $file->getSize(),
            ]);

            if ($previous) {
                Storage::disk('public')->delete($previous->file_path);
                $previous->delete();
            }

            $requirement->update([
                'status' => 'cumple',
                'document_id' => $document->id,
                'notes' => 'Versión firmada cargada por el estudiante.',
            ]);

            $record->update([
                'status' => 'visto_bueno',
                'observations' => null,
            ]);
        });

        return redirect()->route('generated.index', $practice)
            ->with('status', 'Documento firmado cargado. El paso quedó aprobado y se habilitó el siguiente.');
    }

    // Aprueba la impresión de todos los documentos y genera los certificados de las fases completas.
    public function approvePrint(Practice $practice)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403, 'Solo el coordinador puede aprobar la impresión.');
        }

        if ($practice->print_approved_at) {
            return back()->with('status', 'La impresión de estos documentos ya fue aprobada.');
        }

        if (! $practice->generatedDocumentsReady()) {
            return back()->withErrors(['error' => 'Los 10 documentos deben tener el visto bueno del tutor académico antes de aprobar la impresión.']);
        }

        if (! $practice->checklistComplete()) {
            return back()->withErrors(['error' => 'El checklist debe estar completo y marcado por el tutor académico.']);
        }

        DB::transaction(function () use ($practice) {
            $practice->generatedDocuments()->update([
                'status' => 'aprobado_impresion',
                'approved_by' => Auth::id(),
            ]);

            $practice->update([
                'print_approved_at' => now(),
                'print_approved_by' => Auth::id(),
                'status' => 'completada',
            ]);

            foreach ($practice->generatedDocuments()->get() as $record) {
                $this->documents->editorFile(
                    $practice,
                    $record->type,
                    $record,
                    $this->values($practice, $record->type, $record)
                );
            }

            // Opción 3: al aprobar anexos/documentos e impresión, se generan los certificados
            // (no depende del conteo de horas). Se marcan las fases como completadas.
            foreach ($practice->stages as $stage) {
                if ($stage->status !== 'completada') {
                    $stage->update(['status' => 'completada']);
                }
                $this->certificates->createForStage($stage, Auth::user());
            }
        });

        return back()->with('status', 'Impresión aprobada. Se generaron los certificados de las fases completadas.');
    }

    // Vista previa del documento con opciones de edición y descarga.
    public function preview(Practice $practice, string $type)
    {
        $this->authorizePractice($practice);
        $this->ensureType($type);

        $record = $this->record($practice, $type);

        $input = $this->values($practice, $type, $record);
        $this->documents->editorFile($practice, $type, $record, $input);

        $user = Auth::user();
        $canEdit = $user->isAdmin()
            || ($user->isStudent() && $practice->student_id === $user->student?->id);
        $isAssignedTutor = $user->isAcademicTutor() && $this->isAssignedAcademicTutor($practice);

        return view('documents.generated.preview', [
            'practice' => $practice,
            'type' => $type,
            'record' => $record,
            'input' => $input,
            'approved' => $record->isApprovedForPrint(),
            'canEdit' => $canEdit && in_array($record->status, ['borrador', 'observado'], true),
            'canViewOnline' => $canEdit || $isAssignedTutor,
            'renderUrl' => route('generated.render', [$practice, $type]),
            'downloadUrl' => route('generated.download', [$practice, $type]),
            'editorUrl' => route('generated.editor', [$practice, $type]),
        ]);
    }

    // Devuelve el PDF del documento para mostrarlo en el navegador.
    public function render(Practice $practice, string $type)
    {
        $this->authorizePractice($practice);
        $this->ensureType($type);

        $record = $this->record($practice, $type);
        $input = $this->values($practice, $type, $record);
        $pdf = $this->documents->pdf($practice, $type, $input, $record);

        return response($pdf, 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $this->documents->fileName($practice, $type) . '"');
    }

    // Descarga el PDF o el Word (solo si la impresión ya fue aprobada).
    public function download(Request $request, Practice $practice, string $type)
    {
        $this->authorizePractice($practice);
        $this->ensureType($type);

        $record = $this->record($practice, $type);

        if (! $record->isApprovedForPrint()) {
            abort(403, 'El documento todavía no está aprobado para impresión.');
        }

        $input = $this->values($practice, $type, $record);

        if ($request->input('action') === 'word') {
            $word = $this->documents->word($practice, $type, $input, $record);

            return response($word, 200)
                ->header('Content-Type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document')
                ->header('Content-Disposition', 'attachment; filename="' . $this->documents->wordFileName($practice, $type) . '"');
        }

        $this->documents->editorFile($practice, $type, $record, $input);
        $pdf = $this->documents->pdf($practice, $type, $input, $record);

        return response($pdf, 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $this->documents->fileName($practice, $type) . '"');
    }

    // Valida los campos del formulario según la plantilla.
    private function validateInput(Request $request, string $type): array
    {
        $fields = DocumentGenerationService::templates()[$type]['fields'];
        $rules = [];

        foreach (array_keys($fields) as $key) {
            $rules[$key] = ['nullable', 'string'];
        }

        return $request->validate($rules);
    }

    // Comprueba que el tipo de documento exista.
    private function ensureType(string $type): void
    {
        if (! DocumentGenerationService::exists($type)) {
            abort(404, 'Formato de documento no reconocido.');
        }
    }

    // Crea los registros de los 10 documentos si aún no existen.
    private function ensureRecords(Practice $practice): void
    {
        foreach (array_keys(DocumentGenerationService::templates()) as $type) {
            $this->record($practice, $type);
        }
    }

    // Obtiene o crea el registro del documento.
    private function record(Practice $practice, string $type): GeneratedDocument
    {
        return GeneratedDocument::firstOrCreate(
            ['practice_id' => $practice->id, 'type' => $type],
            [
                'data' => $this->documents->defaults($practice, $type),
                'status' => 'borrador',
            ]
        );
    }

    // Une los datos por defecto con lo guardado por el usuario.
    private function values(Practice $practice, string $type, GeneratedDocument $record): array
    {
        $saved = array_filter($record->data ?? [], fn ($value) => $value !== null && $value !== '');

        return array_merge($this->documents->defaults($practice, $type), $saved);
    }

    // Verifica que el documento aún se pueda modificar.
    private function ensureEditable(GeneratedDocument $record): void
    {
        if ($record->isApprovedForPrint()) {
            abort(403, 'El documento ya fue aprobado para impresión y no se puede modificar.');
        }

        if (! in_array($record->status, ['borrador', 'observado', 'visto_bueno'], true)) {
            abort(403, 'Este documento no está editable en su estado actual.');
        }
    }

    // Solo el estudiante dueño o el admin/coordinador pueden editar.
    private function authorizeEdit(Practice $practice): void
    {
        $user = Auth::user();

        if ($user->isAdmin() || ($user->isStudent() && $practice->student_id === $user->student?->id)) {
            return;
        }

        abort(403, 'Solo el estudiante o el coordinador pueden editar estos documentos.');
    }

    // Solo el tutor académico asignado puede revisar.
    private function authorizeAcademicTutor(Practice $practice): void
    {
        if (! Auth::user()->isAcademicTutor() || ! $this->isAssignedAcademicTutor($practice)) {
            abort(403, 'Solo el tutor académico asignado puede revisar estos documentos.');
        }
    }

    // Permite el acceso al admin, al estudiante dueño o al tutor asignado.
    private function authorizePractice(Practice $practice): void
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return;
        }

        if ($user->isStudent() && $practice->student_id === $user->student?->id) {
            return;
        }

        if ($user->isAcademicTutor() && $this->isAssignedAcademicTutor($practice)) {
            return;
        }

        abort(403, 'No tienes acceso a los documentos de esta práctica.');
    }

    // Indica si el usuario conectado es el tutor académico asignado.
    private function isAssignedAcademicTutor(Practice $practice): bool
    {
        $tutorId = Auth::user()->tutor?->id;

        return $tutorId && $practice->academic_tutor_id === $tutorId;
    }
}
