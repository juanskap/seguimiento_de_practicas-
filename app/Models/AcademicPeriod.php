<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicPeriod extends Model
{
    use HasFactory;

    public const SEMESTERS = [
        'tercero' => 'Tercer semestre (96 h)',
        'cuarto' => 'Cuarto semestre (144 h)',
    ];

    protected $fillable = [
        'label', 'semester', 'start_date', 'end_date', 'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public static function forSemester(string $semester): ?self
    {
        return static::where('semester', $semester)
            ->where('is_active', true)
            ->orderByDesc('start_date')
            ->first();
    }

    public static function activeMap()
    {
        return static::where('is_active', true)
            ->orderBy('start_date')
            ->get()
            ->keyBy('semester');
    }

    public function semesterLabel(): string
    {
        return self::SEMESTERS[$this->semester] ?? ucfirst((string) $this->semester);
    }

    public function dateRangeLabel(): string
    {
        return $this->start_date->format('d/m/Y') . ' al ' . $this->end_date->format('d/m/Y');
    }
}
