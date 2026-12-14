<?php

namespace App\Http\Controllers;

use App\Models\Advance;
use App\Models\Certificate;
use App\Models\Company;
use App\Models\Practice;
use App\Models\Student;
use App\Models\User;
use App\Services\ReportProcessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Panel principal del sistema. Muestra contenido distinto según el rol:
 * estudiante, tutor académico o administrador/coordinador.
 */
class DashboardController extends Controller
{
    // Carga las estadísticas y prácticas recientes según el usuario.
    public function index(Request $request)
    {
        $user = Auth::user();

        // Panel del estudiante: sus prácticas, la actual y el avance del informe.
        if ($user->isStudent()) {
            $student = $user->student;
            $practices = $student ? $student->practices()->with(['company', 'stages'])->latest()->get() : collect();
            $current = $practices->firstWhere('status', 'en_curso') ?? $practices->firstWhere('status', 'aprobada');
            $reportPractice = $current ?? $practices->first();
            $reportSteps = $reportPractice
                ? app(ReportProcessService::class)->steps($reportPractice)
                : collect();

            return view('dashboard.student', compact('student', 'practices', 'current', 'reportPractice', 'reportSteps'));
        }

        // Panel del tutor académico: prácticas asignadas, avances pendientes y notificaciones.
        if ($user->isAcademicTutor()) {
            $practices = Practice::where('academic_tutor_id', $user->tutor?->id)
                ->with(['student.user', 'company', 'stages'])
                ->latest()
                ->get();
            $pending = Advance::whereIn('practice_stage_id', $practices->pluck('stages')->flatten()->pluck('id'))
                ->where('status', 'pendiente')
                ->count();
            $tutorNotifCount = GeneratedDocument::whereIn('practice_id', $practices->pluck('id'))
                ->where('status', 'en_revision')
                ->count();

            // Listado de estudiantes numerado (del 1 al 6) con paginación después.
            $allStudents = Student::latest()->get();
            $maxShown = 6;
            $studentCount = $allStudents->count();
            if ($maxShown > 0 && $maxShown < $studentCount) {
                $students = $allStudents->take($maxShown);
                $remaining = $studentCount - $maxShown;
                $viewStudents = true;
            } elseif ($maxShown >= $studentCount) {
                $students = $allStudents;
                $remaining = 0;
                $viewStudents = true;
            } else {
                $students = collect();
                $remaining = 0;
                $viewStudents = false;
            }

            return view('dashboard.tutor', compact('practices', 'pending', 'students', 'remaining', 'viewStudents', 'tutorNotifCount'));
        }

        // Panel del administrador/coordinador: contadores generales del sistema.
        $stats = [
            'students' => Student::count(),
            'companies' => Company::count(),
            'practices' => Practice::count(),
            'in_progress' => Practice::where('status', 'en_curso')->count(),
            'completed' => Practice::where('status', 'completada')->count(),
            'certificates' => Certificate::count(),
            'certificates_96' => Certificate::where('stage', 'primera')->count(),
            'certificates_144' => Certificate::where('stage', 'segunda')->count(),
            'pending_advances' => Advance::where('status', 'pendiente')->count(),
            'users' => User::count(),
        ];

        // Búsqueda de estudiantes por nombre, cédula, código o empresa.
        $search = trim((string) $request->get('search', ''));

        $query = Practice::with(['student.user', 'company']);

        if ($search !== '') {
            $term = '%' . $search . '%';

            $query->where(function ($query) use ($term) {
                $query->where('code', 'like', $term)
                    ->orWhereHas('student', function ($student) use ($term) {
                        $student->where('student_code', 'like', $term)
                            ->orWhere('document_number', 'like', $term)
                            ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $term));
                    })
                    ->orWhereHas('company', fn ($company) => $company->where('name', 'like', $term));
            });
        }

        // La tabla se pagina para que la búsqueda recorra todas las prácticas.
        $recentPractices = $query->latest()->paginate(8)->withQueryString();
        $byStatus = Practice::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('dashboard.admin', compact('stats', 'recentPractices', 'byStatus', 'search'));
    }
}
