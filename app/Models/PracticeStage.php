<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Fase de una práctica. En el flujo nuevo equivale al semestre:
 * tercero = 96 h (primera) y cuarto = 144 h (segunda).
 */
class PracticeStage extends Model
{
    use HasFactory;

    // Horas requeridas, fechas y estado de la fase.
    protected $fillable = [
        'practice_id', 'stage', 'required_hours', 'start_date', 'end_date', 'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // Práctica a la que pertenece la fase.
    public function practice()
    {
        return $this->belongsTo(Practice::class);
    }

    // Avances/horas registradas en esta fase.
    public function advances()
    {
        return $this->hasMany(Advance::class);
    }

    // Certificados emitidos para esta fase.
    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    // Suma de horas que cuentan para la fase.
    public function approvedHours(): float
    {
        return (float) $this->advances()
            ->whereIn('status', Advance::COUNTED_STATUSES)
            ->sum('hours');
    }

    public function pendingHours(): float
    {
        return max(0, $this->required_hours - $this->approvedHours());
    }

    public function progressPercent(): int
    {
        return min(100, (int) round($this->approvedHours() / $this->required_hours * 100));
    }

    public function label(): string
    {
        $practice = $this->practice;

        if ($practice?->semester) {
            return $practice->semesterLabel() . ' (' . $this->required_hours . ' h)';
        }

        return $this->stage === 'primera' ? 'Primera parte (96 h)' : 'Segunda parte (144 h)';
    }

    // Actualiza el estado de la fase según las horas acumuladas.
    public function updateStatus(): void
    {
        if ($this->approvedHours() >= $this->required_hours) {
            $this->status = 'completada';
        } elseif ($this->approvedHours() > 0) {
            $this->status = 'en_curso';
        } else {
            $this->status = 'pendiente';
        }

        $this->save();
    }
}
