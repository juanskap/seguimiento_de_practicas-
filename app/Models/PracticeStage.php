<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PracticeStage extends Model
{
    use HasFactory;

    protected $fillable = [
        'practice_id', 'stage', 'required_hours', 'start_date', 'end_date', 'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function practice()
    {
        return $this->belongsTo(Practice::class);
    }

    public function advances()
    {
        return $this->hasMany(Advance::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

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
