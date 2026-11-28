<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tutor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'company_id', 'name', 'document_number', 'phone', 'position',
        'tutor_type', 'email', 'career', 'can_tutor',
    ];

    protected $casts = ['can_tutor' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function practices()
    {
        return $this->hasMany(Practice::class);
    }

    public function isAcademic(): bool
    {
        return $this->tutor_type === 'academico';
    }

    public function isCompany(): bool
    {
        return $this->tutor_type === 'empresarial';
    }

    public function displayName(): string
    {
        return (string) ($this->name ?: $this->user?->name ?: $this->company?->legal_representative ?: '—');
    }
}
