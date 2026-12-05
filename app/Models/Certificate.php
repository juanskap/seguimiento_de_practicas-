<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Certificado de finalización de una fase/semestre.
 * Tiene código propio y QR para verificación pública.
 */
class Certificate extends Model
{
    use HasFactory;

    // Datos del certificado y copia de los datos del estudiante al emitirlo.
    protected $fillable = [
        'practice_id', 'practice_stage_id', 'stage', 'hours', 'code',
        'issued_at', 'issued_by', 'pdf_path', 'institute_name', 'institute_text',
        'student_name', 'student_document', 'career', 'company_name', 'position',
        'start_date', 'end_date', 'academic_tutor_name', 'company_tutor_name',
        'issuer_name', 'issuer_position',
    ];

    protected $casts = [
        'issued_at' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // Práctica de la que se emite el certificado.
    public function practice()
    {
        return $this->belongsTo(Practice::class);
    }

    // Fase concreta certificada.
    public function practiceStage()
    {
        return $this->belongsTo(PracticeStage::class);
    }

    // Usuario que emitió el certificado.
    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    // URL pública para verificar el certificado por su código.
    public function verificationUrl(): string
    {
        return route('certificates.verify', $this->code);
    }

    // Etiqueta visible del certificado: semestre en el flujo nuevo o parte en prácticas antiguas.
    public function stageLabel(): string
    {
        if ($this->practice?->semester === 'tercero') {
            return 'Tercer semestre';
        }

        if ($this->practice?->semester === 'cuarto') {
            return 'Cuarto semestre';
        }

        // Prácticas antiguas sin semestre asignado: se conservan las dos partes.
        return $this->stage === 'primera' ? 'Primera parte' : 'Segunda parte';
    }

    // Etiqueta con artículo para redactar el texto del certificado de forma correcta.
    public function stagePhrase(): string
    {
        if ($this->practice?->semester === 'tercero') {
            return 'el tercer semestre';
        }

        if ($this->practice?->semester === 'cuarto') {
            return 'el cuarto semestre';
        }

        return $this->stage === 'primera' ? 'la primera parte' : 'la segunda parte';
    }

    public function hoursLabel(): string
    {
        return $this->hours ? $this->hours . ' horas' : '—';
    }

    /* Los campos se llenan con la información de cada estudiante;
       si no se han completado, se toma el valor de la práctica. */

    public function getStudentNameAttribute($value): string
    {
        return $value ?: ($this->practice?->student?->user?->name ?? '—');
    }

    public function getStudentDocumentAttribute($value): string
    {
        return $value ?: ($this->practice?->student?->document_number ?? '—');
    }

    public function getCareerAttribute($value): string
    {
        return $value ?: ($this->practice?->student?->career ?? '—');
    }

    public function getCompanyNameAttribute($value): string
    {
        return $value ?: ($this->practice?->company?->name ?? '—');
    }

    public function getPositionAttribute($value): string
    {
        return $value ?: ($this->practice?->position ?? '—');
    }

    public function getStartDateAttribute($value)
    {
        if ($value) {
            return $value instanceof Carbon ? $value : Carbon::parse($value);
        }

        return $this->practiceStage?->start_date ?? $this->practice?->start_date ?? null;
    }

    public function getEndDateAttribute($value)
    {
        if ($value) {
            return $value instanceof Carbon ? $value : Carbon::parse($value);
        }

        return $this->practiceStage?->end_date ?? $this->practice?->end_date ?? null;
    }

    public function getAcademicTutorNameAttribute($value): string
    {
        return $value ?: ($this->practice?->academicTutor?->user?->name ?? '—');
    }

    public function getCompanyTutorNameAttribute($value): string
    {
        return $value ?: ($this->practice?->tutor?->displayName() ?? '—');
    }

    public function getIssuerNameAttribute($value): string
    {
        return $value ?: ($this->institute_name ?? '—');
    }

    // Genera un código único de certificado: CERT-AAAA-XXXXXXXXXX.
    public static function generateCode(): string
    {
        do {
            $code = 'CERT-' . now()->year . '-' . strtoupper(Str::random(10));
        } while (static::where('code', $code)->exists());

        return $code;
    }
}
