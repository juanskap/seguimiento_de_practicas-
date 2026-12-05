<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Archivo adjunto de una práctica (documentos subidos por el estudiante).
 */
class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'practice_id', 'uploaded_by', 'type', 'title', 'file_path',
        'file_name', 'mime_type', 'size_bytes',
    ];

    // Práctica a la que pertenece el documento.
    public function practice()
    {
        return $this->belongsTo(Practice::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public static function types(): array
    {
        return array_merge(PracticeRequirement::catalog(), [
            'otro' => 'Otro documento',
        ]);
    }
}
