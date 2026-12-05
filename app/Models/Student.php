<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Estudiante: datos académicos y personales asociados a una cuenta de usuario.
 * Un estudiante puede tener varias prácticas (tercero y cuarto semestre).
 */
class Student extends Model
{
    use HasFactory;

    // Campos que se pueden guardar masivamente desde el registro o el panel.
    protected $fillable = [
        'user_id', 'student_code', 'document_type', 'document_number',
        'phone', 'address', 'career', 'period', 'parallel',
        'cycle',
    ];

    // Cuenta de acceso del estudiante.
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Prácticas/postulaciones del estudiante (una por semestre).
    public function practices()
    {
        return $this->hasMany(Practice::class);
    }

    public function fullName(): string
    {
        return $this->user->name;
    }

    /**
     * Genera el siguiente código de estudiante: EST-AAAA-0001, 0002, ...
     * Toma el número más alto de cualquier código existente para continuar la serie.
     */
    public static function generateCode(): string
    {
        $year = now()->year;
        $prefix = "EST-{$year}-";

        $max = 0;
        $codes = static::query()->whereNotNull('student_code')->pluck('student_code');

        foreach ($codes as $existing) {
            if (preg_match('/(\d+)$/', $existing, $matches)) {
                $max = max($max, (int) $matches[1]);
            }
        }

        $next = $max + 1;

        do {
            $code = $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (static::where('student_code', $code)->exists());

        return $code;
    }
}
