<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Periodo referencial de prácticas por semestre.
 * Sirve para avisar si una postulación queda fuera de fechas, pero no bloquea.
 */
class AcademicPeriod extends Model
{
    use HasFactory;

    // Etiquetas de los semestres disponibles.
    public const SEMESTERS = [
        'tercero' => 'Tercer semestre (96 h)',
        'cuarto' => 'Cuarto semestre (144 h)',
    ];

    // Datos del periodo: semestre, etiqueta, rango y estado.
    protected $fillable = [
        'label', 'semester', 'start_date', 'end_date', 'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    // Periodo activo de un semestre concreto (tercero/cuarto).
    public static function forSemester(string $semester): ?self
    {
        return static::where('semester', $semester)
            ->where('is_active', true)
            ->orderByDesc('start_date')
            ->first();
    }

    // Periodos activos indexados por semestre (para mostrar en el formulario).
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
