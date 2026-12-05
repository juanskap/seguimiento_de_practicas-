<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\Company;
use App\Models\Practice;
use App\Models\PracticeStage;
use App\Models\Student;
use App\Models\Tutor;
use App\Services\ReportProcessService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Prácticas/postulaciones de los estudiantes.
 * Lista, crea, edita, aprueba e inicia cada práctica por semestre,
 * controlando cupos de empresa y permisos por rol.
 */
class PracticeController extends Controller
{
    // Listado de prácticas agrupadas por estudiante, con filtros de estado.
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'activas');

        $query = Practice::with(['student.user', 'company', 'tutor', 'certificates']);

        if (Auth::user()->isStudent()) {
            $query->where('student_id', Auth::user()->student?->id);
        } elseif (Auth::user()->isAcademicTutor()) {
            $query->where('academic_tutor_id', Auth::user()->tutor?->id);
        }

        if ($filter === 'completadas') {
            $query->where('status', 'completada');
        } elseif ($filter === 'activas') {
            $query->where('status', '!=', 'completada');
        }

        $practices = $query->latest()->get();
        $groupedPractices = $practices->groupBy('student_id');

        return view('practices.index', compact('practices', 'groupedPractices', 'filter'));
    }

    // Formulario de postulación (solo estudiantes). Muestra empresas con cupo y convenio firmado.
    public function create()
    {
        if (! Auth::user()->isStudent()) {
            abort(403, 'Solo los estudiantes pueden postular.');
        }

        $companies = Company::where('is_active', true)
            ->where('agreement_status', 'firmado')
            ->orderBy('name')
            ->get()
            ->filter(fn (Company $company) => $company->hasSlot());

        $activePeriods = AcademicPeriod::activeMap();

        return view('practices.create', compact('companies', 'activePeriods'));
    }

    // Registra la postulación, valida el cupo y avisa si queda fuera del periodo.
    public function store(Request $request)
    {
        if (! Auth::user()->isStudent()) {
            abort(403);
        }

        $student = Auth::user()->student;
        if (! $student) {
            return back()->withErrors(['error' => 'Completa tu perfil de estudiante antes de postular.']);
        }

        $data = $request->validate([
            'semester' => ['required', 'in:tercero,cuarto'],
            'company_id' => [
                'required',
                Rule::exists('companies', 'id')->where('agreement_status', 'firmado')->where('is_active', true),
            ],
            'position' => ['required', 'string', 'max:150'],
            'practice_code' => ['nullable', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string'],
        ], [
            'company_id.exists' => 'La empresa seleccionada no tiene convenio firmado o no está activa.',
            'end_date.after_or_equal' => 'La fecha final debe ser igual o posterior a la inicial.',
        ]);

        $duplicate = Practice::where('student_id', $student->id)
            ->where('semester', $data['semester'])
            ->whereIn('status', Practice::ACTIVE_STATUSES)
            ->exists();

        if ($duplicate) {
            return back()->withInput()->withErrors([
                'semester' => 'Ya tienes una postulación activa para ' . Practice::semesterName($data['semester']) . '.',
            ]);
        }

        // El periodo es referencial: no bloquea, solo avisa si las fechas quedan fuera del semestre elegido.
        $period = AcademicPeriod::forSemester($data['semester']);
        $warning = null;

        if ($period) {
            $start = Carbon::parse($data['start_date'])->startOfDay();
            $end = Carbon::parse($data['end_date'])->startOfDay();

            if ($start->lt($period->start_date) || $end->gt($period->end_date)) {
                $warning = 'Las fechas quedan fuera del periodo referencial de ' . $period->semesterLabel()
                    . ' (' . $period->dateRangeLabel() . '). La postulación se registró, pero las horas pueden no cuadrar con el semestre.';
            }
        } else {
            $warning = 'El coordinador aún no ha configurado el periodo de referencia de '
                . Practice::semesterName($data['semester']) . '. La postulación se registró igual.';
        }

        $company = Company::findOrFail($data['company_id']);

        if (! $company->hasSlot()) {
            return back()->withInput()->withErrors([
                'company_id' => "La empresa ya alcanzó su cupo de {$company->capacity} estudiantes. Elige otra empresa o espera a que se libere un cupo.",
            ]);
        }

        $practice = Practice::create([
            'code' => Practice::generateCode(),
            'student_id' => $student->id,
            'company_id' => $data['company_id'],
            'semester' => $data['semester'],
            'position' => $data['position'],
            'practice_code' => $data['practice_code'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'notes' => $data['notes'] ?? null,
            'status' => 'postulada',
        ]);

        $redirect = redirect()->route('practices.show', $practice)
            ->with('status', 'Postulación registrada. El coordinador la revisará.');

        if ($warning) {
            $redirect->with('warning', $warning);
        }

        return $redirect;
    }

    // Detalle de la práctica: fases, avances, documentos, checklist y certificados.
    public function show(Practice $practice)
    {
        $this->authorizePractice($practice);

        $practice->load([
            'student.user', 'company', 'tutor', 'academicTutor.user',
            'stages.advances.user', 'documents.uploader', 'requirements.document', 'certificates',
        ]);

        $process = app(ReportProcessService::class);
        $currentRequirement = $process->currentRequirement($practice);
        $checklistSteps = $process->steps($practice);

        $period = $practice->semester ? AcademicPeriod::forSemester($practice->semester) : null;
        // El aviso solo es útil mientras la práctica está activa y tiene un semestre asignado.
        $outsidePeriod = in_array($practice->status, Practice::ACTIVE_STATUSES, true)
            && $period
            && ($practice->start_date->lt($period->start_date) || $practice->end_date->gt($period->end_date));

        return view('practices.show', compact(
            'practice', 'currentRequirement', 'checklistSteps', 'period', 'outsidePeriod'
        ));
    }

    // Formulario de edición: empresa, tutores, fechas y estado.
    public function edit(Practice $practice)
    {
        // Solo la coordinación/admin puede modificar empresa, tutores, fechas y estado.
        $this->authorizePracticeManagement();
        $companies = Company::where('is_active', true)
            ->where('agreement_status', 'firmado')
            ->orderBy('name')
            ->get()
            ->filter(fn (Company $company) => $company->id === $practice->company_id || $company->hasSlot($practice->id));
        $companyTutors = Tutor::where('tutor_type', 'empresarial')
            ->whereNull('user_id')
            ->with('company')
            ->orderBy('id')
            ->get();
        $academicTutors = Tutor::where('tutor_type', 'academico')
            ->where('can_tutor', true)
            ->with('user')
            ->orderBy('id')
            ->get();

        return view('practices.edit', compact('practice', 'companies', 'companyTutors', 'academicTutors'));
    }

    // Actualiza la práctica y sincroniza las fechas de sus fases.
    public function update(Request $request, Practice $practice)
    {
        // Solo la coordinación/admin puede modificar empresa, tutores, fechas y estado.
        $this->authorizePracticeManagement();

        $data = $request->validate([
            'company_id' => [
                'required',
                Rule::exists('companies', 'id')->where('agreement_status', 'firmado')->where('is_active', true),
            ],
            'tutor_id' => [
                'nullable',
                Rule::exists('tutors', 'id')->where(fn ($query) => $query
                    ->where('tutor_type', 'empresarial')
                    ->whereNull('user_id')),
            ],
            'academic_tutor_id' => ['nullable', Rule::exists('tutors', 'id')->where('tutor_type', 'academico')->where('can_tutor', true)],
            'position' => ['required', 'string', 'max:150'],
            'practice_code' => ['nullable', 'string', 'max:50'],
            'schedule_entry' => ['nullable', 'date_format:H:i'],
            'schedule_exit' => ['nullable', 'date_format:H:i'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string'],
            'responsible_name' => ['nullable', 'string', 'max:255'],
            'conclusions' => ['nullable', 'string'],
            'recommendations' => ['nullable', 'string'],
            'status' => ['required', 'in:postulada,aprobada,en_curso,completada,rechazada'],
        ], [
            'company_id.exists' => 'La empresa seleccionada no tiene convenio firmado o no está activa.',
        ]);

        $company = Company::findOrFail($data['company_id']);

        if (! $company->hasSlot($practice->id)) {
            return back()->withInput()->withErrors([
                'company_id' => "La empresa ya alcanzó su cupo de {$company->capacity} estudiantes. Elige otra empresa o espera a que se libere un cupo.",
            ]);
        }

        if ($data['status'] === 'aprobada' && $practice->status === 'postulada') {
            $data['approved_at'] = now();
        }

        $practice->update($data);
        $this->syncStageDates($practice);

        return redirect()->route('practices.show', $practice)->with('status', 'Práctica actualizada.');
    }

    // Elimina la práctica (solo admin/coordinador).
    public function destroy(Practice $practice)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403);
        }

        $practice->delete();

        return redirect()->route('practices.index')->with('status', 'Práctica eliminada.');
    }

    // Aprueba la postulación para que luego pueda iniciarse.
    public function approve(Practice $practice)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403);
        }

        $practice->update([
            'status' => 'aprobada',
            'approved_at' => $practice->approved_at ?? now(),
        ]);

        return back()->with('status', 'Práctica aprobada.');
    }

    // Inicia la práctica aprobada para habilitar el registro de avances.
    public function start(Practice $practice)
    {
        if (! Auth::user()->isAdmin() || ! in_array($practice->status, ['aprobada', 'en_curso'])) {
            abort(403, 'La práctica debe estar aprobada para iniciarla.');
        }

        $practice->update(['status' => 'en_curso']);
        $this->syncStageDates($practice);

        return back()->with('status', 'Práctica iniciada. Ya se pueden registrar avances.');
    }

    // Copia las fechas de la práctica a sus fases (una o dos según el caso).
    private function syncStageDates(Practice $practice): void
    {
        $stages = $practice->stages()->orderBy('id')->get();

        if ($stages->count() === 1) {
            $stages->first()->update([
                'start_date' => $practice->start_date,
                'end_date' => $practice->end_date,
            ]);

            return;
        }

        $first = $stages->firstWhere('stage', 'primera');
        $second = $stages->firstWhere('stage', 'segunda');

        if ($first && $second) {
            $totalDays = max(1, $practice->start_date->diffInDays($practice->end_date));
            $split = $practice->start_date->copy()->addDays((int) round($totalDays * 96 / 240));
            $first->update(['start_date' => $practice->start_date, 'end_date' => $split]);
            $second->update(['start_date' => $split, 'end_date' => $practice->end_date]);
        }
    }

    // La gestión (editar) queda reservada al admin y al coordinador.
    private function authorizePracticeManagement(): void
    {
        if (! Auth::user()->isAdmin()) {
            abort(403, 'Solo la coordinación puede editar la práctica.');
        }
    }

    // Permite ver la práctica solo al admin, al estudiante dueño o a su tutor académico.
    private function authorizePractice(Practice $practice): void
    {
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

        abort(403, 'No tienes acceso a esta práctica.');
    }
}
