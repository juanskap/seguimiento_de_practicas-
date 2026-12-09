<?php

namespace App\Http\Controllers;

use App\Models\GeneratedDocument;
use App\Models\Practice;
use App\Services\DocumentGenerationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Edición en línea de los documentos con ONLYOFFICE.
 * Sirve el archivo Word al editor, recibe el guardado por callback y firma
 * los enlaces con tokens para evitar accesos no autorizados.
 */
class OnlyofficeController extends Controller
{
    // Servicio que genera y guarda los archivos Word.
    public function __construct(private DocumentGenerationService $documents)
    {
    }

    // Prepara la configuración del editor y muestra la pantalla de ONLYOFFICE.
    public function editor(Practice $practice, string $type)
    {
        $this->ensureType($type);
        $this->authorizeEditor($practice);

        $record = $this->record($practice, $type);
        $canEdit = $this->canEditDocument($practice, $record);
        $editableStatus = in_array($record->status, ['borrador', 'observado', 'visto_bueno'], true);
        $editMode = $canEdit && $editableStatus;

        // Quien edita debe estar en el paso permitido; en modo vista solo se consulta.
        if ($editMode) {
            $this->ensureCurrentStep($practice, $type);
            $this->ensureEditable($record);
        }

        $path = $this->documents->editorFile(
            $practice,
            $type,
            $record,
            $this->values($practice, $type, $record)
        );

        $fileToken = $this->fileToken($practice, $type, 'file');
        $callbackToken = $this->fileToken($practice, $type, 'callback');

        $config = [
            'documentType' => 'word',
            'title' => $this->documents->wordFileName($practice, $type),
            'document' => [
                'fileType' => 'docx',
                'key' => $record->editorKey(),
                'title' => $this->documents->wordFileName($practice, $type),
                'url' => route('onlyoffice.file', [
                    'practice' => $practice->id,
                    'type' => $type,
                    'token' => $fileToken,
                ]),
                'permissions' => [
                    'edit' => $editMode,
                    'download' => true,
                    'print' => true,
                ],
            ],
            'editorConfig' => [
                'mode' => $editMode ? 'edit' : 'view',
                'callbackUrl' => route('onlyoffice.callback', [
                    'practice' => $practice->id,
                    'type' => $type,
                    'token' => $callbackToken,
                ]),
                'user' => [
                    'id' => (string) Auth::id(),
                    'name' => Auth::user()->name,
                ],
                'customization' => [
                    'forcesave' => $editMode,
                    'autosave' => $editMode,
                ],
            ],
        ];

        $secret = (string) config('onlyoffice.jwt_secret');
        if ($secret !== '') {
            $config['token'] = $this->jwtEncode($config, $secret);
        }

        return view('documents.generated.editor', [
            'practice' => $practice,
            'type' => $type,
            'record' => $record,
            'config' => $config,
            'apiUrl' => rtrim((string) config('onlyoffice.url'), '/') . '/web-apps/apps/api/documents/api.js',
            'indexUrl' => route('generated.index', $practice),
            'submitUrl' => route('generated.submit', [$practice, $type]),
            'fileSize' => strlen((string) \Illuminate\Support\Facades\Storage::disk('local')->get($path)),
            'canEdit' => $editMode,
        ]);
    }

    // Entrega el archivo Word a ONLYOFFICE (enlace firmado).
    public function file(Request $request, Practice $practice, string $type)
    {
        $this->ensureType($type);
        $this->verifyFileToken($request, $practice, $type, 'file');

        $record = $this->record($practice, $type);
        $path = $this->documents->editorFile(
            $practice,
            $type,
            $record,
            $this->values($practice, $type, $record)
        );

        return response(\Illuminate\Support\Facades\Storage::disk('local')->get($path), 200)
            ->header('Content-Type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document')
            ->header('Content-Disposition', 'attachment; filename="document.docx"');
    }

    // Recibe el aviso de ONLYOFFICE y guarda los cambios del documento.
    public function callback(Request $request, Practice $practice, string $type): JsonResponse
    {
        $this->ensureType($type);
        $this->verifyFileToken($request, $practice, $type, 'callback');
        $this->verifyJwt($request);

        $payload = $request->json()->all();
        if (! $payload) {
            $payload = $request->all();
        }

        $status = (int) ($payload['status'] ?? 0);
        $record = $this->record($practice, $type);

        if (! empty($payload['key']) && $payload['key'] !== $record->editorKey()) {
            Log::warning('ONLYOFFICE devolvió una clave de documento distinta.', [
                'expected' => $record->editorKey(),
                'received' => $payload['key'],
            ]);
        }

        if (in_array($status, [2, 6], true) && ! empty($payload['url'])) {
            if ($record->isApprovedForPrint() || $practice->print_approved_at) {
                Log::warning('Se intentó guardar un documento después de aprobar la impresión.', [
                    'practice_id' => $practice->id,
                    'type' => $type,
                ]);

                return response()->json(['error' => 0]);
            }

            try {
                $contents = $this->download($payload['url']);
                $this->documents->storeEditedFile($record, $contents);
            } catch (\Throwable $exception) {
                Log::error('Error al guardar el documento editado en ONLYOFFICE: ' . $exception->getMessage());

                return response()->json(['error' => 0]);
            }
        }

        return response()->json(['error' => 0]);
    }

    // Comprueba que el tipo de documento exista.
    private function ensureType(string $type): void
    {
        if (! DocumentGenerationService::exists($type)) {
            abort(404, 'Formato de documento no reconocido.');
        }
    }

    // Pueden abrirlo: admin, estudiante dueño o tutor académico asignado (el tutor en modo vista).
    private function authorizeEditor(Practice $practice): void
    {
        $user = Auth::user();

        if ($user->isAdmin() || ($user->isStudent() && $practice->student_id === $user->student?->id)) {
            return;
        }

        if ($user->isAcademicTutor() && $practice->academic_tutor_id === $user->tutor?->id) {
            return;
        }

        abort(403, 'No tienes acceso a este documento.');
    }

    // Solo admin o estudiante dueño pueden editar; el tutor solo puede ver.
    private function canEditDocument(Practice $practice, GeneratedDocument $record): bool
    {
        $user = Auth::user();

        if ($record->isApprovedForPrint() || $practice->print_approved_at) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $user->isStudent() && $practice->student_id === $user->student?->id;
    }

    // Obtiene o crea el registro del documento.
    private function record(Practice $practice, string $type): GeneratedDocument
    {
        return GeneratedDocument::firstOrCreate(
            ['practice_id' => $practice->id, 'type' => $type],
            [
                'data' => $this->documents->defaults($practice, $type),
                'status' => 'borrador',
            ]
        );
    }

    // Une los datos por defecto con lo guardado por el usuario.
    private function values(Practice $practice, string $type, GeneratedDocument $record): array
    {
        $saved = array_filter($record->data ?? [], fn ($value) => $value !== null && $value !== '');

        return array_merge($this->documents->defaults($practice, $type), $saved);
    }

    // Verifica que el documento aún se pueda editar.
    private function ensureEditable(GeneratedDocument $record): void
    {
        if ($record->isApprovedForPrint()) {
            abort(403, 'El documento ya fue aprobado para impresión y no se puede modificar.');
        }

        if (! in_array($record->status, ['borrador', 'observado', 'visto_bueno'], true)) {
            abort(403, 'Este documento no está editable en su estado actual.');
        }
    }

    // Firma los enlaces de archivo y callback para que ONLYOFFICE los use.
    private function fileToken(Practice $practice, string $type, string $action): string
    {
        return hash_hmac(
            'sha256',
            $action . ':' . $practice->id . ':' . $type,
            (string) config('onlyoffice.file_secret')
        );
    }

    // Comprueba que el token del enlace sea válido.
    private function verifyFileToken(Request $request, Practice $practice, string $type, string $action): void
    {
        $token = (string) $request->query('token', '');
        $expected = $this->fileToken($practice, $type, $action);

        if (! hash_equals($expected, $token)) {
            abort(403, 'Enlace de ONLYOFFICE no válido.');
        }
    }

    // Valida el JWT que envía ONLYOFFICE cuando hay secreto configurado.
    private function verifyJwt(Request $request): void
    {
        $secret = (string) config('onlyoffice.jwt_secret');
        if ($secret === '') {
            return;
        }

        $header = $request->header('Authorization', '');
        $token = str_starts_with($header, 'Bearer ') ? substr($header, 7) : '';
        if ($token === '' && ! empty($request->input('token'))) {
            $token = (string) $request->input('token');
        }

        if ($token === '') {
            return;
        }

        $payload = $this->jwtDecode($token, $secret);
        if (! is_array($payload)) {
            Log::warning('ONLYOFFICE envió un token JWT no válido.');
        }
    }

    // Utilidades JWT (codificar, decodificar y base64 URL).
    private function jwtEncode(array $payload, string $secret): string
    {
        $header = $this->base64UrlEncode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $body = $this->base64UrlEncode(json_encode($payload));
        $signature = $this->base64UrlEncode(hash_hmac('sha256', $header . '.' . $body, $secret, true));

        return $header . '.' . $body . '.' . $signature;
    }

    private function jwtDecode(string $token, string $secret): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return null;
        }

        [$header, $body, $signature] = $parts;
        $expected = $this->base64UrlEncode(hash_hmac('sha256', $header . '.' . $body, $secret, true));

        if (! hash_equals($expected, $signature)) {
            return null;
        }

        $decoded = json_decode($this->base64UrlDecode($body), true);

        return is_array($decoded) ? $decoded : null;
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return (string) base64_decode(strtr($data, '-_', '+/'));
    }

    // Descarga el archivo editado que ONLYOFFICE deja en su URL temporal.
    private function download(string $url): string
    {
        $contents = @file_get_contents($url);
        if ($contents === false) {
            throw new RuntimeException('No se pudo descargar el archivo guardado por ONLYOFFICE.');
        }

        return $contents;
    }
}
