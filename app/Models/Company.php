<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'ruc', 'email', 'phone', 'address', 'canton', 'province',
        'economic_activity', 'legal_representative', 'website', 'is_active',
        'agreement_status', 'agreement_number', 'agreement_date', 'agreement_notes',
        'capacity',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'agreement_date' => 'date',
        'capacity' => 'integer',
    ];

    /**
     * Estados que ocupan un cupo de la empresa hasta que el estudiante
     * completa o rechaza la práctica.
     */
    public const OCCUPYING_STATUSES = Practice::ACTIVE_STATUSES;

    public function activePractices()
    {
        return $this->hasMany(Practice::class)->whereIn('status', self::OCCUPYING_STATUSES);
    }

    public function occupiedSlots(?int $excludePracticeId = null): int
    {
        $query = $this->activePractices();

        if ($excludePracticeId !== null) {
            $query->where('id', '!=', $excludePracticeId);
        }

        // Un estudiante con dos postulaciones (96 h y 144 h) ocupa un solo cupo.
        return (int) $query->distinct()->count('student_id');
    }

    public function availableSlots(?int $excludePracticeId = null): int
    {
        return max(0, $this->capacityValue() - $this->occupiedSlots($excludePracticeId));
    }

    public function hasSlot(?int $excludePracticeId = null): bool
    {
        return $this->availableSlots($excludePracticeId) > 0;
    }

    public function isFull(?int $excludePracticeId = null): bool
    {
        return ! $this->hasSlot($excludePracticeId);
    }

    private function capacityValue(): int
    {
        return max(1, (int) ($this->capacity ?: 3));
    }

    public function practices()
    {
        return $this->hasMany(Practice::class);
    }

    public function tutors()
    {
        return $this->hasMany(Tutor::class);
    }

    public function supervisors()
    {
        return $this->hasMany(Tutor::class)->where('tutor_type', 'empresarial');
    }

    public function supervisor()
    {
        return $this->hasOne(Tutor::class)->where('tutor_type', 'empresarial');
    }
}
