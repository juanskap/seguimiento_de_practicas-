<?php

namespace App\Http\Controllers;

use App\Models\Advance;
use App\Models\Certificate;
use App\Models\Company;
use App\Models\Practice;
use App\Models\PracticeStage;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Reportes y estadísticas de prácticas.
 * El coordinador ve todo; el tutor académico solo sus prácticas asignadas.
 */
class ReportController extends Controller
{
    // Calcula contadores, horas, distribuciones y rankings según el rol.
    public function index()
    {
        $user = Auth::user();
        $tutorId = null;

        if ($user->isTutor()) {
            if (! $user->isAcademicTutor()) {
                abort(403, 'Los reportes están disponibles solo para el tutor académico.');
            }

            $tutorId = $user->tutor?->id;

            if (! $tutorId) {
                abort(403, 'Tu perfil de tutor no está completo.');
            }
        }

        $practiceIds = $tutorId
            ? Practice::where('academic_tutor_id', $tutorId)->pluck('id')->all()
            : null;
        $stageIds = $practiceIds
            ? PracticeStage::whereIn('practice_id', $practiceIds)->pluck('id')->all()
            : null;
        $studentIds = $practiceIds
            ? Practice::whereIn('id', $practiceIds)->pluck('student_id')->all()
            : null;
        $companyIds = $practiceIds
            ? Practice::whereIn('id', $practiceIds)->pluck('company_id')->all()
            : null;

        $studentsQuery = Student::query();
        $practicesQuery = Practice::query();
        $companiesQuery = Company::query();
        $certificatesQuery = Certificate::query();
        $advancesQuery = Advance::approved();
        $pendingQuery = Advance::query();
        $byStatusQuery = Practice::query();
        $hoursByCompanyQuery = Practice::join('companies', 'companies.id', '=', 'practices.company_id')
            ->join('practice_stages', 'practice_stages.practice_id', '=', 'practices.id')
            ->join('advances', 'advances.practice_stage_id', '=', 'practice_stages.id')
            ->whereIn('advances.status', Advance::COUNTED_STATUSES);
        $topStudentsQuery = Practice::join('students', 'students.id', '=', 'practices.student_id')
            ->join('users', 'users.id', '=', 'students.user_id')
            ->join('practice_stages', 'practice_stages.practice_id', '=', 'practices.id')
            ->join('advances', 'advances.practice_stage_id', '=', 'practice_stages.id')
            ->whereIn('advances.status', Advance::COUNTED_STATUSES);

        if ($practiceIds !== null) {
            $studentsQuery->whereIn('id', $studentIds);
            $practicesQuery->whereIn('id', $practiceIds);
            $companiesQuery->whereIn('id', $companyIds);
            $certificatesQuery->whereIn('practice_id', $practiceIds);
            $byStatusQuery->whereIn('id', $practiceIds);
            $hoursByCompanyQuery->whereIn('practices.id', $practiceIds);
            $topStudentsQuery->whereIn('practices.id', $practiceIds);
        }

        if ($stageIds !== null) {
            $advancesQuery->whereIn('practice_stage_id', $stageIds);
            $pendingQuery->whereIn('practice_stage_id', $stageIds);
        }

        $totals = [
            'students' => $studentsQuery->count(),
            'practices' => $practicesQuery->count(),
            'companies' => $companiesQuery->count(),
            'certificates' => $certificatesQuery->count(),
            'certificates_96' => (clone $certificatesQuery)->where('stage', 'primera')->count(),
            'certificates_144' => (clone $certificatesQuery)->where('stage', 'segunda')->count(),
            'approved_hours' => (float) $advancesQuery->sum('hours'),
            'pending_advances' => $pendingQuery->where('status', 'pendiente')->count(),
        ];

        $byStatus = $byStatusQuery->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        $hoursByCompany = (clone $hoursByCompanyQuery)
            ->selectRaw('companies.name, SUM(advances.hours) as total')
            ->groupBy('companies.id', 'companies.name')
            ->orderByDesc('total')
            ->get();

        $monthly = (clone $advancesQuery)
            ->selectRaw("DATE_FORMAT(date, '%Y-%m') as month, SUM(hours) as total")
            ->groupBy('month')->orderBy('month')->get();

        $topStudents = $topStudentsQuery
            ->selectRaw('users.name, SUM(advances.hours) as total')
            ->groupBy('students.id', 'users.name')
            ->orderByDesc('total')->take(10)->get();

        $scope = $tutorId ? 'Mis prácticas asignadas' : 'Todas las prácticas';

        return view('reports.index', compact('totals', 'byStatus', 'hoursByCompany', 'monthly', 'topStudents', 'scope'));
    }
}
