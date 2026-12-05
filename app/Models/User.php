<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

/**
 * Usuario del sistema: admin, coordinador, tutor académico o estudiante.
 * El rol determina a qué módulos puede entrar.
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Datos básicos de la cuenta.
    protected $fillable = [
        'name', 'email', 'password', 'role', 'is_active', 'avatar',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Perfil de estudiante asociado a la cuenta (si aplica).
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    // Perfil de tutor asociado a la cuenta (si aplica).
    public function tutor()
    {
        return $this->hasOne(Tutor::class);
    }

    /**
     * Admin funcional: incluye al administrador oculto y al coordinador.
     * Se usa para permitir el acceso a empresas, usuarios y periodos.
     */
    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'coordinador'], true);
    }

    // Coordinador de prácticas.
    public function isCoordinator(): bool
    {
        return $this->role === 'coordinador';
    }

    // Administrador único y oculto del sistema.
    public function isSystemAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Estudiante.
    public function isStudent(): bool
    {
        return $this->role === 'estudiante';
    }

    // Tutor (puede ser académico o empresarial).
    public function isTutor(): bool
    {
        return $this->role === 'tutor';
    }

    // Tutor académico (docente con seguimiento).
    public function isAcademicTutor(): bool
    {
        return $this->isTutor() && $this->tutor?->isAcademic();
    }

    // Nombre visible del rol.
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

    // URL pública del avatar (o null si no tiene foto).
    public function avatarUrl(): ?string
    {
        if (! $this->avatar || ! Storage::disk('public')->exists($this->avatar)) {
            return null;
        }

        return Storage::disk('public')->url($this->avatar);
    }
}
