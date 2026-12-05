<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\PracticeStage;
use App\Models\User;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Endroid\QrCode\RoundBlockSizeMode\RoundBlockSizeModeMargin;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;

/**
 * Crea los certificados de finalización por fase/semestre,
 * incluyendo su código único, el QR y el PDF listo para descargar.
 */
class CertificateService
{
    // Datos fijos de la institución que aparecen en el certificado.
    public const INSTITUTE_NAME = 'INSTITUTO SUPERIOR TECNOLÓGICO "EL LIBERTADOR"';

    public const INSTITUTE_TEXT = 'Certifica que el estudiante ha cumplido satisfactoriamente el proceso de formación práctica en el entorno laboral real, de acuerdo con el plan de aprendizaje aprobado por la institución.';

    // Crea el certificado de una fase completada (si ya existe, lo devuelve).
    public function createForStage(PracticeStage $stage, User $issuer): Certificate
    {
        $existing = Certificate::where('practice_stage_id', $stage->id)->first();
        if ($existing) {
            return $existing;
        }

        $practice = $stage->practice->load(['student.user', 'company', 'tutor', 'academicTutor.user']);

        $certificate = Certificate::create([
            'practice_id' => $practice->id,
            'practice_stage_id' => $stage->id,
            'stage' => $stage->stage,
            'hours' => $stage->required_hours,
            'code' => Certificate::generateCode(),
            'issued_at' => now()->toDateString(),
            'issued_by' => $issuer->id,
            'institute_name' => self::INSTITUTE_NAME,
            'institute_text' => self::INSTITUTE_TEXT,
            // Información tomada del estudiante; editable después desde el panel.
            'student_name' => $practice->student->user->name,
            'student_document' => $practice->student->document_number,
            'career' => $practice->student->career,
            'company_name' => $practice->company->name,
            'position' => $practice->position,
            'start_date' => $stage->start_date ?? $practice->start_date,
            'end_date' => $stage->end_date ?? $practice->end_date,
            'academic_tutor_name' => $practice->academicTutor?->user?->name,
            'company_tutor_name' => $practice->tutor?->displayName(),
            'issuer_name' => self::INSTITUTE_NAME,
            'issuer_position' => 'Responsable de Prácticas Preprofesionales',
        ]);

        $this->generateFiles($certificate);

        return $certificate;
    }

    // Genera el QR y el PDF del certificado.
    public function generateFiles(Certificate $certificate): void
    {
        $this->generateQr($certificate);
        $this->generatePdf($certificate);
    }

    // Genera el código QR que apunta a la verificación pública.
    public function generateQr(Certificate $certificate): void
    {
        $result = Builder::create()
            ->writer(new PngWriter())
            ->data($certificate->verificationUrl())
            ->encoding(new Encoding('UTF-8'))
            ->errorCorrectionLevel(new ErrorCorrectionLevelHigh())
            ->size(400)
            ->margin(10)
            ->roundBlockSizeMode(new RoundBlockSizeModeMargin())
            ->build();

        Storage::disk('public')->put("certificates/{$certificate->code}.png", $result->getString());
    }

    // Genera el PDF del certificado a partir de la vista de diseño.
    public function generatePdf(Certificate $certificate): void
    {
        $certificate->loadMissing('practice.student.user', 'practice.company', 'practiceStage');

        $pdf = app('dompdf.wrapper')->loadView('certificates.design', ['certificate' => $certificate]);
        $pdf->setPaper('a4', 'landscape');

        Storage::disk('public')->put("certificates/{$certificate->code}.pdf", $pdf->output());

        $certificate->update(['pdf_path' => "certificates/{$certificate->code}.pdf"]);
    }
}
