<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Practice extends Model
{
    use HasFactory;

    /**
     * Estados que mantienen una práctica activa y, por ejemplo, ocupan cupo.
     */
    public const ACTIVE_STATUSES = ['postulada', 'aprobada', 'en_curso'];

    public const SEMESTER_LABELS = [
        'tercero' => 'Tercer semestre (96 h)',
        'cuarto' => 'Cuarto semestre (144 h)',
    ];

    public const SEMESTER_STAGES = [
        'tercero' => 'primera',
        'cuarto' => 'segunda',
    ];

    public const SEMESTER_HOURS = [
        'tercero' => 96,
        'cuarto' => 144,
    ];

    protected $fillable = [
        'code', 'practice_code', 'semester', 'student_id', 'company_id', 'tutor_id',
        'academic_tutor_id', 'position', 'schedule_entry', 'schedule_exit',
        'start_date', 'end_date', 'status', 'notes', 'responsible_name',
        'conclusions', 'recommendations', 'approved_at',
        'print_approved_at', 'print_approved_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
        'print_approved_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function tutor()
    {
        return $this->belongsTo(Tutor::class);
    }

    public function academicTutor()
    {
        return $this->belongsTo(Tutor::class, 'academic_tutor_id');
    }

    public function stages()
    {
        return $this->hasMany(PracticeStage::class);
    }

    public function requirements()
    {
        return $this->hasMany(PracticeRequirement::class);
    }

    public function advances()
    {
        return $this->hasManyThrough(Advance::class, PracticeStage::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function generatedDocuments()
    {
        return $this->hasMany(GeneratedDocument::class);
    }

    public function generatedDocumentsReady(): bool
    {
        $records = $this->generatedDocuments()->get();
        $expected = count(\App\Services\DocumentGenerationService::templates());

        return $records->count() === $expected
            && $records->every(fn ($record) => in_array($record->status, ['visto_bueno', 'aprobado_impresion'], true));
    }

    public function checklistComplete(): bool
    {
        return $this->requirements()->exists()
            && ! $this->requirements()->where('status', '!=', 'cumple')->exists();
    }

    public function certificateFor(string $stage): ?Certificate
    {
        return $this->certificates()->where('stage', $stage)->first();
    }

    protected static function booted(): void
    {
        static::created(function (Practice $practice) {
            $semester = $practice->semester;

            if ($semester && isset(self::SEMESTER_STAGES[$semester])) {
                // Nuevo flujo: una postulación = un semestre = una fase y un certificado.
                $practice->stages()->create([
                    'stage' => self::SEMESTER_STAGES[$semester],
                    'required_hours' => self::SEMESTER_HOURS[$semester],
                    'start_date' => $practice->start_date,
                    'end_date' => $practice->end_date,
                    'status' => 'pendiente',
                ]);
            } else {
                // Prácticas anteriores: se conservan las dos fases de 96 h y 144 h.
                $practice->stages()->createMany([
                    ['stage' => 'primera', 'required_hours' => 96, 'status' => 'pendiente'],
                    ['stage' => 'segunda', 'required_hours' => 144, 'status' => 'pendiente'],
                ]);
            }

            $practice->requirements()->createMany(
                collect(PracticeRequirement::catalog())->map(fn ($label, $key) => [
                    'key' => $key,
                    'label' => $label,
                    'status' => 'pendiente',
                ])->values()->all()
            );
        });
    }

    public static function semesterName(?string $semester): string
    {
        return self::SEMESTER_LABELS[$semester] ?? 'Práctica anterior (dos fases)';
    }

    public function semesterLabel(): string
    {
        return self::semesterName($this->semester);
    }

    public function requiredHours(): float
    {
        return (float) $this->stages()->sum('required_hours');
    }

    public function hoursLabel(): string
    {
        if (! $this->semester) {
            return '240 h (96 h + 144 h)';
        }

        return self::SEMESTER_HOURS[$this->semester] . ' h';
    }

    public function approvedHours(): float
    {
        return (float) $this->advances()
            ->whereIn('advances.status', Advance::COUNTED_STATUSES)
            ->sum('advances.hours');
    }

    public function progressPercent(): int
    {
        $total = max(1, $this->requiredHours());

        return min(100, (int) round($this->approvedHours() / $total * 100));
    }

    public function isComplete(): bool
    {
        return $this->stages()->exists()
            && ! $this->stages()->where('status', '!=', 'completada')->exists();
    }

    public static function generateCode(): string
    {
        $year = now()->year;

        return DB::transaction(function () use ($year) {
            $last = static::whereYear('created_at', $year)->lockForUpdate()->max('id') ?? 0;

            return sprintf('PRAC-%d-%05d', $year, $last + 1);
        });
    }
}
