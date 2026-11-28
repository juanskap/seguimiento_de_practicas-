<?php

namespace App\Http\Controllers;

use App\Models\Advance;
use App\Models\Certificate;
use App\Models\Company;
use App\Models\Practice;
use App\Models\Student;
use App\Models\User;
use App\Services\ReportProcessService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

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

        if ($user->isAcademicTutor()) {
            $practices = Practice::where('academic_tutor_id', $user->tutor?->id)
                ->with(['student.user', 'company', 'stages'])
                ->latest()
                ->get();
            $pending = Advance::whereIn('practice_stage_id', $practices->pluck('stages')->flatten()->pluck('id'))
                ->where('status', 'pendiente')
                ->count();

            return view('dashboard.tutor', compact('practices', 'pending'));
        }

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

        $recentPractices = Practice::with(['student.user', 'company'])->latest()->take(8)->get();
        $byStatus = Practice::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('dashboard.admin', compact('stats', 'recentPractices', 'byStatus'));
    }
}
