<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'student_code', 'document_type', 'document_number',
        'phone', 'address', 'career', 'period', 'parallel',
        'cycle',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function practices()
    {
        return $this->hasMany(Practice::class);
    }

    public function fullName(): string
    {
        return $this->user->name;
    }

    public static function generateCode(): string
    {
        $year = now()->year;
        $prefix = "EST-{$year}-";

        $last = static::query()
            ->where('student_code', 'like', $prefix . '%')
            ->orderByDesc('student_code')
            ->value('student_code');

        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        do {
            $code = $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (static::where('student_code', $code)->exists());

        return $code;
    }
}
