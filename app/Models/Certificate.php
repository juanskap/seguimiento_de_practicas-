<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Certificate extends Model
{
    use HasFactory;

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

    public function practice()
    {
        return $this->belongsTo(Practice::class);
    }

    public function practiceStage()
    {
        return $this->belongsTo(PracticeStage::class);
    }

    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function verificationUrl(): string
    {
        return route('certificates.verify', $this->code);
    }

    public function stageLabel(): string
    {
        return $this->stage === 'primera' ? 'Primera parte' : 'Segunda parte';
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

    public static function generateCode(): string
    {
        do {
            $code = 'CERT-' . now()->year . '-' . strtoupper(Str::random(10));
        } while (static::where('code', $code)->exists());

        return $code;
    }
}
