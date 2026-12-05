<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Avance de práctica: registro de actividad y horas de un día.
 * Las horas se calculan según hora de ingreso y salida.
 */
class Advance extends Model
{
    use HasFactory;

    /**
     * Estados que cuentan para la bitácora de horas.
     * "registrado" es el estado normal del estudiante; "aprobado" se conserva
     * para los avances revisados individualmente en el flujo anterior.
     */
    public const COUNTED_STATUSES = ['registrado', 'aprobado'];

    protected $fillable = [
        'practice_stage_id', 'user_id', 'date', 'hours', 'activity',
        'entry_time', 'exit_time', 'notes', 'student_signature', 'tutor_signature',
        'status', 'approved_by', 'approved_at',
    ];

    protected $casts = [
        'date' => 'date',
        'hours' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    // Fase (semestre) a la que pertenece el avance.
    public function stage()
    {
        return $this->belongsTo(PracticeStage::class, 'practice_stage_id');
    }

    // Usuario que registró el avance (normalmente el estudiante).
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Usuario que aprobó el avance (flujo anterior).
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Avances que ya cuentan para las horas (registrado o aprobado).
    public function scopeApproved($query)
    {
        return $query->whereIn('status', self::COUNTED_STATUSES);
    }

    public function scopeCounted($query)
    {
        return $query->whereIn('status', self::COUNTED_STATUSES);
    }
}
