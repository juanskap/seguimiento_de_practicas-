<?php

namespace App\Services;

use App\Models\Advance;
use App\Models\GeneratedDocument;
use App\Models\Practice;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;
use ZipArchive;

/**
 * Genera los formatos oficiales del informe de prácticas a partir de los
 * documentos Word originales, conservando su diseño y sus tablas.
 */
class DocumentGenerationService
{
    public const TEMPLATES = [
        'caratula' => [
            'label' => 'Carátula del informe',
            'view' => 'documents.templates.caratula',
            'fields' => ['date' => 'Fecha del documento'],
        ],
        'acta_compromiso' => [
            'label' => 'Acta de compromiso',
            'view' => 'documents.templates.acta-compromiso',
            'fields' => ['date' => 'Fecha del documento'],
        ],
        'acta_seguridad' => [
            'label' => 'Acta de seguridad y medios de protección',
            'view' => 'documents.templates.acta-seguridad',
            'fields' => [
                'date' => 'Fecha del documento',
                'time' => 'Hora de reunión',
                'safety_responsible' => 'Responsable de la capacitación',
                'observations' => 'Observaciones generales',
            ],
        ],
        'plan_aprendizaje' => [
            'label' => 'Plan de aprendizaje práctico y de rotación',
            'view' => 'documents.templates.plan-aprendizaje',
            'fields' => [
                'competencies' => 'Competencias (una por línea)',
                'evaluation' => 'Evaluación de resultados (una por línea)',
            ],
        ],
        'ficha_supervision' => [
            'label' => 'Ficha de supervisión del estudiante',
            'view' => 'documents.templates.ficha-supervision',
            'fields' => [
                'date' => 'Fecha de supervisión',
                'days_worked' => 'Días laborados desde el inicio',
                'hours_to_date' => 'Horas prácticas a la fecha',
                'qualitative' => 'Calificación cualitativa',
                'suggestions' => 'Sugerencias',
            ],
        ],
        'evaluacion_academica' => [
            'label' => 'Evaluación del tutor académico',
            'view' => 'documents.templates.evaluacion-academica',
            'fields' => [
                'supervision_dates' => 'Fechas de supervisión (una por línea)',
                'activities' => 'Actividades desarrolladas (una por línea)',
            ],
        ],
        'bitacora' => [
            'label' => 'Bitácora del estudiante',
            'view' => 'documents.templates.bitacora',
            'fields' => [],
        ],
        'seguimiento_control' => [
            'label' => 'Seguimiento y control de estudiantes',
            'view' => 'documents.templates.seguimiento-control',
            'fields' => [
                'visits' => 'Visitas de seguimiento (una por línea: fecha | actividad)',
            ],
        ],
        'informe_estudiante' => [
            'label' => 'Informe del estudiante',
            'view' => 'documents.templates.informe-estudiante',
            'fields' => [
                'conclusions' => 'Conclusiones',
                'recommendations' => 'Recomendaciones',
                'annexes' => 'Anexos (uno por línea)',
            ],
        ],
        'checklist' => [
            'label' => 'Checklist del informe',
            'view' => 'documents.templates.checklist',
            'fields' => [],
        ],
    ];

    // Catálogo de las 10 plantillas disponibles.
    public static function templates(): array
    {
        return self::TEMPLATES;
    }

    // Indica si el tipo de documento existe.
    public static function exists(string $type): bool
    {
        return array_key_exists($type, self::TEMPLATES);
    }

    // Valores iniciales sugeridos para cada documento según la práctica.
    public function defaults(Practice $practice, string $type): array
    {
        $practice->loadMissing([
            'student.user', 'company', 'tutor', 'academicTutor.user',
            'stages.advances', 'requirements',
        ]);

        $advances = $this->advances($practice);
        $activities = $advances->pluck('activity')->filter()->unique()->values()->all();
        $supervisionDates = $advances->pluck('date')->filter()
            ->unique(fn ($date) => $date->format('Y-m-d'))
            ->sort()
            ->map(fn ($date) => $date->format('d/m/Y'))
            ->values()->all();

        $visits = collect($supervisionDates)->map(
            fn ($date) => "{$date} | Se efectúa la inspección por el tutor académico y se verifica el cumplimiento de las tareas asignadas."
        )->all();

        return [
            'date' => now()->format('d/m/Y'),
            'time' => $practice->schedule_entry ?: '08:00',
            'safety_responsible' => $practice->company->legal_representative
                ?: ($practice->tutor?->displayName() ?? '—'),
            'observations' => 'Se socializó la información sobre seguridad, medios de protección y gestión integral de riesgos.',
            'competencies' => implode("\n", [
                'Combina racionalmente los conocimientos teóricos con los conocimientos prácticos.',
                'Demuestra capacidad creadora e innovadora en los proyectos y trabajos desarrollados.',
                'Elabora y presenta los trabajos en forma adecuada y en normalidad.',
                'Capacidad de desempeño de funciones secundarias asignadas.',
                'Conoce y aplica los conceptos básicos de la carrera en la solución de problemas inherentes a su especialidad.',
            ]),
            'evaluation' => implode("\n", $activities ?: ['Participación activa en las actividades planificadas.']),
            'days_worked' => (string) $advances->pluck('date')->unique(fn ($d) => $d->format('Y-m-d'))->count(),
            'hours_to_date' => (string) $advances->sum('hours'),
            'qualitative' => 'Excelente',
            'suggestions' => 'Continuar con el desarrollo de las actividades asignadas y mantener la responsabilidad demostrada.',
            'supervision_dates' => implode("\n", array_slice($supervisionDates, 0, 4)),
            'activities' => implode("\n", array_slice($activities, 0, 8)),
            'visits' => implode("\n", $visits),
            'conclusions' => $practice->conclusions ?: 'El estudiante cumplió satisfactoriamente las actividades planificadas, aplicando los conocimientos de la carrera en el entorno laboral real.',
            'recommendations' => $practice->recommendations ?: 'Se recomienda mantener la organización del proyecto, aplicar buenas prácticas de desarrollo y continuar fortaleciendo el aprendizaje autónomo.',
            'annexes' => 'Anexo 1: Evidencias de las actividades realizadas.',
            'merits' => 'El estudiante demostró interés por aprender, responsabilidad, puntualidad y respeto en el desarrollo de las actividades asignadas.',
            'weaknesses' => 'Se recomienda fortalecer la aplicación de los conocimientos técnicos en situaciones prácticas.',
            'guidance' => 'Se sugiere continuar con capacitaciones prácticas que permitan afianzar el uso de herramientas propias de la carrera.',
            'curriculum_recommendations' => 'Se recomienda mantener actualizados los contenidos de la malla curricular conforme a la evolución tecnológica.',
        ];
    }

    // Arma todos los datos que usan las vistas de los documentos.
    public function data(Practice $practice, string $type, array $input = []): array
    {
        $practice->loadMissing([
            'student.user', 'company', 'tutor', 'academicTutor.user',
            'stages.advances', 'requirements',
        ]);

        $advances = $this->advances($practice);
        $defaults = $this->defaults($practice, $type);
        $values = array_merge($defaults, array_filter($input, fn ($value) => $value !== null && $value !== ''));

        $student = $practice->student;
        $company = $practice->company;
        $start = $practice->start_date;

        $weeks = $advances->groupBy(function ($advance) use ($start) {
            return max(1, (int) floor($start->diffInDays($advance->date) / 7) + 1);
        })->map(function ($items, $week) use ($start) {
            $from = $start->copy()->addWeeks($week - 1);
            $to = $from->copy()->addDays(6);

            return [
                'number' => $week,
                'from' => $from->format('d/m/Y'),
                'to' => $to->format('d/m/Y'),
                'activities' => $items->pluck('activity')->filter()->unique()->values()->all(),
            ];
        })->values();

        return [
            'practice' => $practice,
            'student' => $student,
            'company' => $company,
            'academicTutor' => $practice->academicTutor,
            'companyTutor' => $practice->tutor,
            'advances' => $advances,
            'weeks' => $weeks,
            'requirements' => $practice->requirements,
            'code' => $practice->practice_code ?: $practice->code,
            'institute' => config('institute'),
            'type' => $type,
            'title' => self::TEMPLATES[$type]['label'],
            'forPdf' => false,
            'lines' => function ($value) {
                if (is_array($value)) {
                    $value = implode("\n", collect($value)->flatten()->all());
                }

                return collect(preg_split('/\r\n|\r|\n/', (string) $value))
                    ->map(fn ($line) => trim($line))
                    ->filter()
                    ->values()
                    ->all();
            },
            'input' => $values,
        ];
    }

    /**
     * Ruta de la plantilla Word original ya saneada para el tipo indicado.
     */
    public function templatePath(string $type): string
    {
        $path = storage_path('app/templates/generated/' . $type . '.docx');

        if (! file_exists($path)) {
            throw new RuntimeException('No existe la plantilla Word del documento ' . $type . '.');
        }

        return $path;
    }

    /**
     * Crea el Word del estudiante rellenando los marcadores de la plantilla.
     * El archivo resultante conserva el formato original porque solo se
     * sustituye texto dentro de los nodos existentes del DOCX.
     */
    public function docx(Practice $practice, string $type, array $input = []): string
    {
        if (! self::exists($type)) {
            abort(404);
        }

        $template = $this->templatePath($type);
        $temp = tempnam(sys_get_temp_dir(), 'practice-docx-');
        copy($template, $temp);

        $values = $this->placeholderValues($practice, $type, $input);
        $zip = new ZipArchive();

        if ($zip->open($temp) !== true) {
            @unlink($temp);
            throw new RuntimeException('No se pudo abrir la plantilla Word.');
        }

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if (! str_ends_with($name, '.xml')) {
                continue;
            }

            $xml = (string) $zip->getFromIndex($i);
            $xml = $this->replacePlaceholders($xml, $values);
            $zip->addFromString($name, $xml);
        }

        $zip->close();
        $bytes = (string) file_get_contents($temp);
        @unlink($temp);

        return $bytes;
    }

    /**
     * Asegura que el documento editable exista en almacenamiento.
     */
    public function editorFile(
        Practice $practice,
        string $type,
        GeneratedDocument $record,
        array $input = []
    ): string {
        $path = $record->file_path ?: $this->editorFilePath($practice, $record, $type);

        if (! $record->file_path || ! Storage::disk('local')->exists($path)) {
            return $this->regenerateFile($practice, $type, $record, $input);
        }

        return $path;
    }

    /**
     * Vuelve a crear el Word desde la plantilla cuando cambian los datos.
     */
    public function regenerateFile(
        Practice $practice,
        string $type,
        GeneratedDocument $record,
        array $input = []
    ): string {
        $path = $this->editorFilePath($practice, $record, $type);
        Storage::disk('local')->put($path, $this->docx($practice, $type, $input));

        $record->update([
            'file_path' => $path,
            'file_version' => $record->file_version + 1,
            'file_updated_at' => now(),
        ]);

        return $path;
    }

    /**
     * Guarda la versión devuelta por ONLYOFFICE.
     */
    public function storeEditedFile(
        GeneratedDocument $record,
        string $contents,
        string $fileName = 'document.docx'
    ): void {
        if (! str_starts_with($contents, 'PK')) {
            throw new RuntimeException('ONLYOFFICE no devolvió un archivo Word válido.');
        }

        $temp = tempnam(sys_get_temp_dir(), 'onlyoffice-');
        file_put_contents($temp, $contents);

        $zip = new ZipArchive();
        $valid = $zip->open($temp) === true;
        if ($valid) {
            $valid = $zip->locateName('word/document.xml') !== false;
            $zip->close();
        }
        @unlink($temp);

        if (! $valid) {
            throw new RuntimeException('El archivo guardado por ONLYOFFICE no es un DOCX válido.');
        }

        $path = $record->file_path;
        if (! $path) {
            throw new RuntimeException('El documento todavía no tiene un archivo editable.');
        }

        Storage::disk('local')->put($path, $contents);
        $record->update([
            'file_version' => $record->file_version + 1,
            'file_updated_at' => now(),
        ]);
    }

    // Devuelve el PDF del documento (convierte el Word o usa el guardado).
    public function pdf(Practice $practice, string $type, array $input = [], ?GeneratedDocument $record = null): string
    {
        if (! self::exists($type)) {
            abort(404);
        }

        if ($record) {
            $path = $this->editorFile($practice, $type, $record, $input);
            $docx = Storage::disk('local')->get($path);
        } else {
            $docx = $this->docx($practice, $type, $input);
        }

        return $this->convertToPdf($docx);
    }

    // Devuelve el archivo Word editable.
    public function word(Practice $practice, string $type, array $input = [], ?GeneratedDocument $record = null): string
    {
        if (! self::exists($type)) {
            abort(404);
        }

        if ($record && $record->file_path && Storage::disk('local')->exists($record->file_path)) {
            return (string) Storage::disk('local')->get($record->file_path);
        }

        return $this->docx($practice, $type, $input);
    }

    // Nombre del archivo PDF para descargar.
    public function fileName(Practice $practice, string $type): string
    {
        $name = Str::slug($this->studentName($practice) . '-' . self::TEMPLATES[$type]['label']);

        return $name . '.pdf';
    }

    // Nombre del archivo Word para descargar.
    public function wordFileName(Practice $practice, string $type): string
    {
        return pathinfo($this->fileName($practice, $type), PATHINFO_FILENAME) . '.docx';
    }

    // Nombre completo del estudiante (o un texto genérico).
    public function studentName(Practice $practice): string
    {
        return $practice->student?->user?->name ?? 'estudiante';
    }

    // Ruta interna del Word editable del documento.
    private function editorFilePath(Practice $practice, GeneratedDocument $record, string $type): string
    {
        return 'generated_documents/' . $practice->id . '/' . $type . '_' . $record->id . '.docx';
    }

    /**
     * @return array<string, string>
     */
    private function placeholderValues(Practice $practice, string $type, array $input): array
    {
        $practice->loadMissing([
            'student.user', 'company', 'tutor', 'academicTutor.user', 'stages.advances',
        ]);

        $defaults = $this->defaults($practice, $type);
        $input = array_merge($defaults, array_filter($input, fn ($value) => $value !== null && $value !== ''));

        $student = $practice->student;
        $company = $practice->company;
        $companyTutor = $practice->tutor;
        $academicTutor = $practice->academicTutor;
        $start = $practice->start_date ?: now();

        $advances = $this->advances($practice);
        $activities = $this->lines($input['activities'] ?? '');
        $activities = $activities ?: $advances->pluck('activity')->filter()->unique()->values()->all();
        $dates = $this->lines($input['supervision_dates'] ?? '');
        $dates = $dates ?: $advances->pluck('date')->filter()
            ->unique(fn ($date) => $date->format('Y-m-d'))
            ->sort()
            ->map(fn ($date) => $date->format('d/m/Y'))
            ->values()->all();

        $values = [
            'academic_tutor_document' => $academicTutor?->document_number ?: '—',
            'academic_tutor_email' => $academicTutor?->email ?: ($academicTutor?->user?->email ?: '—'),
            'academic_tutor_name' => $academicTutor?->user?->name ?: ($practice->responsible_name ?: config('institute.responsible')),
            'career' => $student?->career ?: 'Desarrollo de Software',
            'career_upper' => mb_strtoupper($student?->career ?: 'Desarrollo de Software', 'UTF-8'),
            'competencies_heading' => 'COMPETENCIAS ESPECÍFICAS DE LA CARRERA DE ' . mb_strtoupper($student?->career ?: 'Desarrollo de Software', 'UTF-8'),
            'city' => $company?->canton ?: config('institute.city'),
            'company_address' => $company?->address ?: '—',
            'company_email' => $company?->email ?: '—',
            'company_name' => $company?->name ?: '—',
            'company_phone' => $company?->phone ?: '—',
            'company_tutor_document' => $companyTutor?->document_number ?: '—',
            'company_tutor_name' => $companyTutor?->displayName() ?: ($company?->legal_representative ?: '—'),
            'company_tutor_position' => $companyTutor?->position ?: 'Supervisor de la entidad formadora',
            'cycle' => $student?->cycle ?: 'cuarto semestre',
            'date' => (string) ($input['date'] ?? now()->format('d/m/Y')),
            'date_long' => $this->longDate(now()),
            'days_worked' => (string) ($input['days_worked'] ?? '—'),
            'end_date' => $practice->end_date ? $practice->end_date->format('d/m/Y') : '—',
            'end_date_long' => $practice->end_date ? $this->longDate($practice->end_date) : '—',
            'entry_time' => $practice->schedule_entry ?: '08:00',
            'exit_time' => $practice->schedule_exit ?: '17:00',
            'guidance' => (string) ($input['guidance'] ?? $defaults['guidance']),
            'hours_to_date' => (string) ($input['hours_to_date'] ?? '—'),
            'merits' => (string) ($input['merits'] ?? $defaults['merits']),
            'observations' => (string) ($input['observations'] ?? $defaults['observations']),
            'parallel' => $student?->parallel ?: '—',
            'period' => $student?->period ?: now()->format('Y') . '-' . now()->format('Y'),
            'practice_code' => $practice->practice_code ?: $practice->code,
            'province' => $company?->province ?: 'Bolívar',
            'qualitative' => (string) ($input['qualitative'] ?? 'Excelente'),
            'recommendations' => (string) ($input['recommendations'] ?? $defaults['recommendations']),
            'responsible_name' => config('institute.responsible'),
            'start_date' => $start->format('d/m/Y'),
            'start_date_long' => $this->longDate($start),
            'student_document' => $student?->document_number ?: '—',
            'student_name' => $this->studentName($practice),
            'student_name_short' => collect(explode(' ', $this->studentName($practice)))->first() ?: 'Estudiante',
            'student_name_upper' => mb_strtoupper($this->studentName($practice), 'UTF-8'),
            'student_phone' => $student?->phone ?: '—',
            'supervision_date' => $dates[0] ?? $start->format('d/m/Y'),
            'supervision_date_long' => isset($dates[0])
                ? $this->longDate(Carbon::createFromFormat('d/m/Y', $dates[0]) ?: $start)
                : $this->longDate($start),
            'supervision_dates' => implode(', ', $dates),
            'time' => (string) ($input['time'] ?? '08:00'),
            'total_hours' => (string) ($practice->approvedHours() ?: $practice->requiredHours()),
            'weaknesses' => (string) ($input['weaknesses'] ?? $defaults['weaknesses']),
            'curriculum_recommendations' => (string) ($input['curriculum_recommendations'] ?? $defaults['curriculum_recommendations']),
        ];

        $zip = new ZipArchive();
        $zip->open($this->templatePath($type));
        $xml = '';
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if (str_ends_with($name, '.xml')) {
                $xml .= (string) $zip->getFromIndex($i);
            }
        }
        $zip->close();

        preg_match_all('/\$\{([a-z_]+)_(\d+)\}/', $xml, $matches, PREG_SET_ORDER);
        foreach ($matches as $match) {
            [$full, $key, $index] = $match;
            $position = (int) $index - 1;

            if ($key === 'activity' || $key === 'activities') {
                $values[$full] = $activities[$position] ?? '';
            } elseif ($key === 'date' || $key === 'supervision_date') {
                $values[$full] = $dates[$position] ?? '';
            } elseif ($key === 'entry_time') {
                $values[$full] = $values['entry_time'];
            } elseif ($key === 'exit_time') {
                $values[$full] = $values['exit_time'];
            } elseif ($key === 'hours') {
                $values[$full] = $values['total_hours'];
            }
        }

        return $values;
    }

    // Reemplaza los marcadores ${campo} del Word por los valores reales.
    private function replacePlaceholders(string $xml, array $values): string
    {
        foreach ($values as $key => $value) {
            $value = is_array($value) ? implode(', ', $value) : (string) $value;
            $value = str_replace(["\r\n", "\r", "\n"], ' ', $value);
            $value = htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $xml = str_replace('${' . $key . '}', $value, $xml);
        }

        return preg_replace('/\$\{[a-z_]+\}/', '', $xml) ?? $xml;
    }

    // Convierte un texto con saltos de línea en un arreglo de líneas.
    private function lines($value): array
    {
        if (is_array($value)) {
            return collect($value)->flatten()->filter()->values()->all();
        }

        return collect(preg_split('/\r\n|\r|\n/', (string) $value))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    // Formatea una fecha larga en español (ej.: 05 de diciembre de 2026).
    private function longDate($date): string
    {
        Carbon::setLocale('es');

        return Carbon::parse($date)->translatedFormat('d \\d\\e F \\d\\e Y');
    }

    // Convierte el Word a PDF con LibreOffice en modo oculto.
    private function convertToPdf(string $docx): string
    {
        $binary = config('onlyoffice.libreoffice');
        if (! $binary || ! file_exists($binary)) {
            throw new RuntimeException('No se encontró LibreOffice para convertir el Word a PDF.');
        }

        $base = sys_get_temp_dir() . '/seguimiento-practicas-' . Str::random(8);
        $profile = $base . '/profile';
        $output = $base . '/output';
        mkdir($profile, 0755, true);
        mkdir($output, 0755, true);
        $docxPath = $base . '/document.docx';
        file_put_contents($docxPath, $docx);

        $profileUri = 'file:///' . str_replace('\\', '/', $profile);
        $process = new Process([
            $binary,
            '-env:UserInstallation=' . $profileUri,
            '--headless',
            '--convert-to',
            'pdf:writer_pdf_Export',
            '--outdir',
            $output,
            $docxPath,
        ]);
        $process->setTimeout(180);
        $process->run();

        $pdfPath = $output . '/document.pdf';
        if (! $process->isSuccessful() || ! file_exists($pdfPath)) {
            throw new RuntimeException('No se pudo convertir el documento a PDF: ' . $process->getErrorOutput());
        }

        $pdf = (string) file_get_contents($pdfPath);
        @unlink($docxPath);
        @unlink($pdfPath);
        @rmdir($output);
        $this->deleteDirectory($profile);
        @rmdir($base);

        return $pdf;
    }

    // Borra una carpeta temporal con todo su contenido.
    private function deleteDirectory(string $directory): void
    {
        if (! is_dir($directory)) {
            return;
        }

        foreach (scandir($directory) as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $path = $directory . '/' . $entry;
            is_dir($path) ? $this->deleteDirectory($path) : @unlink($path);
        }
        @rmdir($directory);
    }

    // Avances que cuentan para los documentos (registrados/aprobados).
    private function advances(Practice $practice): Collection
    {
        return $practice->stages->flatMap(fn ($stage) => $stage->advances)
            ->whereIn('status', Advance::COUNTED_STATUSES)
            ->sortBy('date')
            ->values();
    }
}
