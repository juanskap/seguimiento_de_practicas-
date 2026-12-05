<?php

namespace App\Http\Controllers;

use App\Models\Advance;
use App\Models\Practice;
use App\Models\PracticeStage;
use App\Services\CertificateService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Registro de avances (horas de práctica).
 * El estudiante anota actividad, fecha y horas; el sistema calcula las horas.
 */
class AdvanceController extends Controller
{
    // Servicio que genera el certificado cuando la fase se completa.
    public function __construct(private CertificateService $certificates)
    {
    }

    // Formulario para registrar un nuevo avance en una fase.
    public function create(Practice $practice, PracticeStage $stage)
    {
        $this->authorizeStage($practice, $stage);

        if (Auth::user()->isTutor()) {
            abort(403, 'Los tutores revisan los avances; no los registran.');
        }

        if ($practice->status !== 'en_curso' && ! Auth::user()->isAdmin()) {
            return back()->withErrors(['error' => 'La práctica aún no está en curso.']);
        }

        return view('advances.create', compact('practice', 'stage'));
    }

    // Guarda el avance, calcula las horas y actualiza el estado de la fase.
    public function store(Request $request, Practice $practice, PracticeStage $stage)
    {
        $this->authorizeStage($practice, $stage);

        if (Auth::user()->isTutor()) {
            abort(403, 'Los tutores revisan los avances; no los registran.');
        }

        $data = $request->validate([
            'date' => ['required', 'date'],
            'entry_time' => ['required', 'date_format:H:i'],
            'exit_time' => ['required', 'date_format:H:i'],
            'activity' => ['required', 'string', 'min:5'],
        ], [
            'entry_time.required' => 'Ingresa la hora de ingreso.',
            'exit_time.required' => 'Ingresa la hora de salida.',
        ]);

        $entry = Carbon::createFromFormat('H:i', $data['entry_time']);
        $exit = Carbon::createFromFormat('H:i', $data['exit_time']);
        $minutes = $entry->diffInMinutes($exit);

        if ($minutes <= 0) {
            return back()->withErrors(['exit_time' => 'La hora de salida debe ser posterior a la de ingreso.'])->withInput();
        }

        // Se redondea a medias horas, igual que se muestra en el formulario.
        $hours = round($minutes / 30) * 0.5;
        $remaining = $stage->pendingHours();

        if ($hours > $remaining) {
            return back()->withErrors([
                'exit_time' => "Las horas calculadas ({$hours}) superan las {$remaining} horas que faltan para completar esta fase.",
            ])->withInput();
        }

        // El avance no queda pendiente: cuenta para la bitácora desde que se registra.
        // La firma y revisión se hacen después sobre el documento completo.
        $stage->advances()->create([
            'user_id' => Auth::id(),
            'date' => $data['date'],
            'entry_time' => $data['entry_time'],
            'exit_time' => $data['exit_time'],
            'hours' => $hours,
            'activity' => $data['activity'],
            'status' => 'registrado',
            'approved_by' => null,
            'approved_at' => null,
        ]);

        $stage->updateStatus();
        $this->maybeIssueCertificate($stage);
        $this->maybeCompletePractice($practice);

        return redirect()->route('practices.show', $practice)->with('status', 'Avance registrado correctamente.');
    }

    // Aprueba un avance del flujo anterior (deja de ser necesario en el flujo nuevo).
    public function approve(Advance $advance)
    {
        $this->authorizeStage($advance->stage->practice, $advance->stage);

        $advance->update([
            'status' => 'aprobado',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        $stage = $advance->stage;
        $stage->updateStatus();
        $this->maybeIssueCertificate($stage);
        $this->maybeCompletePractice($stage->practice);

        return back()->with('status', 'Avance aprobado.');
    }

    // Rechaza un avance para que no cuente en las horas.
    public function reject(Advance $advance)
    {
        $this->authorizeStage($advance->stage->practice, $advance->stage);

        $advance->update([
            'status' => 'rechazado',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return back()->with('status', 'Avance rechazado.');
    }

    // Elimina un avance y recalcula las horas de la fase.
    public function destroy(Advance $advance)
    {
        $user = Auth::user();

        if (! $user->isAdmin() && $advance->user_id !== $user->id) {
            abort(403);
        }

        $stage = $advance->stage;
        $advance->delete();
        $stage->updateStatus();

        return back()->with('status', 'Avance eliminado.');
    }

    /**
     * Si la parte ya está completa y el coordinador aprobó la impresión,
     * se genera su certificado (96 h o 144 h según corresponda).
     */
    // Si ya se completaron las horas y la impresión está aprobada, genera el certificado.
    private function maybeIssueCertificate(PracticeStage $stage): void
    {
        $stage->refresh();

        if ($stage->status === 'completada' && $stage->practice->print_approved_at) {
            $this->certificates->createForStage($stage, Auth::user());
        }
    }

    // Marca la práctica como completada cuando horas y checklist están listos.
    private function maybeCompletePractice(Practice $practice): void
    {
        // Las horas permiten cerrar la fase, pero la práctica termina cuando
        // también están firmados y aprobados los documentos del checklist.
        if ($practice->isComplete() && $practice->checklistComplete() && $practice->status !== 'completada') {
            $practice->update(['status' => 'completada']);
        }
    }

    // Valida que la fase pertenezca a la práctica y que el usuario tenga acceso.
    private function authorizeStage(Practice $practice, PracticeStage $stage): void
    {
        if ($stage->practice_id !== $practice->id) {
            abort(404);
        }

        $user = Auth::user();

        if ($user->isAdmin()) {
            return;
        }

        if ($user->isStudent() && $practice->student_id === $user->student?->id) {
            return;
        }

        if ($user->isAcademicTutor() && $practice->academic_tutor_id === $user->tutor?->id) {
            return;
        }

        abort(403);
    }
}
