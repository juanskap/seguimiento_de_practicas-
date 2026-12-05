<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Practice;
use App\Models\PracticeStage;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Certificados de finalización por semestre/fase.
 * Genera el PDF con código y QR, permite verificación pública y descarga.
 */
class CertificateController extends Controller
{
    // Servicio que crea el certificado y sus archivos.
    public function __construct(private CertificateService $certificates)
    {
    }

    // Formulario para emitir el certificado de una fase completada.
    public function create(Practice $practice, PracticeStage $stage)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403, 'Solo el administrador puede emitir certificados.');
        }

        if ($stage->practice_id !== $practice->id) {
            abort(404);
        }

        if ($stage->status !== 'completada') {
            return back()->withErrors(['error' => 'Esta parte debe completar sus horas antes de emitir el certificado.']);
        }

        if (Certificate::where('practice_stage_id', $stage->id)->exists()) {
            return redirect()->route('certificates.show', Certificate::where('practice_stage_id', $stage->id)->first());
        }

        return view('certificates.create', compact('practice', 'stage'));
    }

    // Guarda el certificado con los datos editados y genera el PDF.
    public function store(Request $request, Practice $practice, PracticeStage $stage)
    {
        if (! Auth::user()->isAdmin() || $stage->practice_id !== $practice->id || $stage->status !== 'completada') {
            abort(403);
        }

        $data = $this->validateData($request);
        $certificate = $this->certificates->createForStage($stage, Auth::user());
        $certificate->update($data);
        $this->certificates->generateFiles($certificate);

        return redirect()->route('certificates.show', $certificate)
            ->with('status', "Certificado de la {$certificate->stageLabel()} emitido correctamente.");
    }

    // Muestra el certificado emitido.
    public function show(Certificate $certificate)
    {
        $certificate->load('practice.student.user', 'practice.company', 'practiceStage', 'issuer');

        return view('certificates.show', compact('certificate'));
    }

    // Formulario de edición del certificado.
    public function edit(Certificate $certificate)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('certificates.edit', compact('certificate'));
    }

    // Actualiza los datos y regenera el PDF.
    public function update(Request $request, Certificate $certificate)
    {
        if (! Auth::user()->isAdmin()) {
            abort(403);
        }

        $certificate->update($this->validateData($request));
        $this->certificates->generateFiles($certificate);

        return redirect()->route('certificates.show', $certificate)
            ->with('status', 'Certificado actualizado y PDF regenerado.');
    }

    // Verificación pública: busca el certificado por su código (sin login).
    public function verify(string $code)
    {
        $certificate = Certificate::where('code', $code)
            ->with('practice.student.user', 'practice.company', 'practice.stages')
            ->first();

        return view('certificates.verify', compact('certificate', 'code'));
    }

    // Descarga el PDF; si no existe lo genera en ese momento.
    public function download(Certificate $certificate)
    {
        if (! $certificate->pdf_path || ! Storage::disk('public')->exists($certificate->pdf_path)) {
            $this->certificates->generatePdf($certificate);
        }

        return Storage::disk('public')->download(
            $certificate->pdf_path,
            "Certificado-{$certificate->code}.pdf"
        );
    }

    // Reglas de validación de los datos del certificado.
    private function validateData(Request $request): array
    {
        return $request->validate([
            'institute_name' => ['required', 'string', 'max:255'],
            'institute_text' => ['nullable', 'string'],
            'student_name' => ['nullable', 'string', 'max:255'],
            'student_document' => ['nullable', 'string', 'max:50'],
            'career' => ['nullable', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:150'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'academic_tutor_name' => ['nullable', 'string', 'max:255'],
            'company_tutor_name' => ['nullable', 'string', 'max:255'],
            'issuer_name' => ['nullable', 'string', 'max:255'],
            'issuer_position' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
