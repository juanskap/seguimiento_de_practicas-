<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Requisito del checklist de la práctica.
 * Cada práctica nace con el catálogo completo en estado "pendiente".
 */
class PracticeRequirement extends Model
{
    use HasFactory;

    /**
     * Requisitos que no se generan desde el sistema y necesitan un archivo cargado.
     * Los demás se completan con las plantillas del informe.
     */
    public const UPLOAD_KEYS = [
        'convenio_formacion',
        'hoja_vida_socio_empleo',
        'copia_cedula',
        'oficio_peticion_estudiante',
        'oficio_solicitud_empresa',
        'designacion_supervisor',
        'evaluacion_tutor_empresarial',
        'certificado_empresa',
    ];

    /**
     * Requisitos del checklist que se completan con una plantilla del informe.
     * La carátula y el checklist final son documentos complementarios.
     */
    public const TEMPLATE_BY_KEY = [
        'acta_compromiso' => 'acta_compromiso',
        'plan_aprendizaje' => 'plan_aprendizaje',
        'acta_seguridad' => 'acta_seguridad',
        'fichas_supervision' => 'ficha_supervision',
        'evaluacion_tutor_academico' => 'evaluacion_academica',
        'bitacora_estudiante' => 'bitacora',
        'seguimiento_control' => 'seguimiento_control',
        'informe_estudiante' => 'informe_estudiante',
    ];

    /**
     * Documentos que, después de revisados, deben subirse firmados (foto o escaneado).
     */
    public const SIGNATURE_KEYS = [
        'acta_compromiso',
    ];

    protected $fillable = [
        'practice_id', 'key', 'label', 'status', 'document_id', 'notes',
    ];

    // Práctica a la que pertenece el requisito.
    public function practice()
    {
        return $this->belongsTo(Practice::class);
    }

    // Archivo cargado cuando el requisito lo requiere.
    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    // Indica si el requisito se completa subiendo un archivo.
    public function requiresUpload(): bool
    {
        return in_array($this->key, self::UPLOAD_KEYS, true);
    }

    public function sourceLabel(): string
    {
        return $this->requiresUpload() ? 'Requiere archivo' : 'Se genera en el sistema';
    }

    // Devuelve el tipo de plantilla asociada al requisito (si existe).
    public function templateType(): ?string
    {
        return self::TEMPLATE_BY_KEY[$this->key] ?? null;
    }

    public function requiresSignedScan(): bool
    {
        return in_array($this->key, self::SIGNATURE_KEYS, true);
    }

    public static function keyForTemplate(string $type): ?string
    {
        $key = array_search($type, self::TEMPLATE_BY_KEY, true);

        return $key === false ? null : $key;
    }

    public static function stepNumber(string $key): int
    {
        $position = array_search($key, array_keys(self::catalog()), true);

        return $position === false ? 0 : $position + 1;
    }

    /**
     * Checklist oficial del informe de prácticas preprofesionales.
     */
    public static function catalog(): array
    {
        return [
            'convenio_formacion' => 'Convenio de formación práctica en el entorno laboral real',
            'hoja_vida_socio_empleo' => 'Hoja de vida en formato Socio Empleo',
            'copia_cedula' => 'Copia de cédula',
            'oficio_peticion_estudiante' => 'Oficio de petición de prácticas (estudiante)',
            'oficio_solicitud_empresa' => 'Oficio de solicitud de prácticas (coordinador – empresa)',
            'designacion_supervisor' => 'Designación de supervisor de prácticas',
            'acta_compromiso' => 'Acta de compromiso',
            'plan_aprendizaje' => 'Plan de aprendizaje práctico y de rotación',
            'acta_seguridad' => 'Acta de seguridad y medios de protección',
            'evaluacion_tutor_empresarial' => 'Evaluación del desempeño por el tutor empresarial',
            'fichas_supervision' => 'Fichas de supervisión del estudiante',
            'evaluacion_tutor_academico' => 'Evaluación de desempeño por el tutor académico',
            'bitacora_estudiante' => 'Bitácora del estudiante',
            'seguimiento_control' => 'Seguimiento y control de estudiantes',
            'informe_estudiante' => 'Informe del estudiante',
            'certificado_empresa' => 'Certificado de finalización por parte de la empresa',
        ];
    }
}
