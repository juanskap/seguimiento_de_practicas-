<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'is_active', 'avatar',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function tutor()
    {
        return $this->hasOne(Tutor::class);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'coordinador'], true);
    }

    public function isCoordinator(): bool
    {
        return $this->role === 'coordinador';
    }

    public function isSystemAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStudent(): bool
    {
        return $this->role === 'estudiante';
    }

    public function isTutor(): bool
    {
        return $this->role === 'tutor';
    }

    public function isAcademicTutor(): bool
    {
        return $this->isTutor() && $this->tutor?->isAcademic();
    }

    public function roleLabel(): string
    {
        if ($this->isAdmin()) {
            return 'Coordinador de Prácticas';
        }

        if ($this->isStudent()) {
            return 'Estudiante';
        }

        if ($this->isTutor()) {
            return 'Tutor académico';
        }

        return ucfirst($this->role);
    }

    public function avatarUrl(): ?string
    {
        if (! $this->avatar || ! Storage::disk('public')->exists($this->avatar)) {
            return null;
        }

        return Storage::disk('public')->url($this->avatar);
    }
}
