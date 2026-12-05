<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Documento generado a partir de una plantilla del informe.
 * Guarda el contenido, el estado de revisión y el archivo editable.
 */
class GeneratedDocument extends Model
{
    use HasFactory;

    // Estados posibles del documento durante el flujo de revisión.
    public const STATUSES = [
        'borrador' => 'Borrador',
        'en_revision' => 'En revisión',
        'observado' => 'Observado',
        'visto_bueno' => 'Visto bueno',
        'aprobado_impresion' => 'Aprobado para impresión',
    ];

    protected $fillable = [
        'practice_id', 'type', 'data', 'status', 'observations',
        'flagged_text', 'coordinator_observations',
        'file_path', 'file_version', 'file_updated_at',
        'submitted_by', 'reviewed_by', 'approved_by', 'observed_by', 'observed_at',
    ];

    protected $casts = [
        'data' => 'array',
        'observed_at' => 'datetime',
        'file_updated_at' => 'datetime',
    ];

    // Práctica a la que pertenece el documento.
    public function practice()
    {
        return $this->belongsTo(Practice::class);
    }

    // Usuario que envió el documento a revisión.
    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function observer()
    {
        return $this->belongsTo(User::class, 'observed_by');
    }

    // Texto legible del estado.
    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', (string) $this->status));
    }

    public function isApprovedForPrint(): bool
    {
        return $this->status === 'aprobado_impresion';
    }

    public function editorKey(): string
    {
        return substr(md5($this->id . '|' . $this->file_version . '|' . optional($this->file_updated_at)->timestamp), 0, 24);
    }
}
