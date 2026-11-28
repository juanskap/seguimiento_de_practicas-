<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Practice;
use App\Services\ReportProcessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DocumentController extends Controller
{
    public function store(Request $request, Practice $practice)
    {
        $this->authorizePractice($practice);

        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(Document::types()))],
            'title' => ['required', 'string', 'max:150'],
            'file' => ['required', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png,doc,docx'],
        ]);

        $requirement = $practice->requirements()->where('key', $data['type'])->first();

        if ($requirement && ! Auth::user()->isAdmin()
            && ! app(ReportProcessService::class)->isRequirementUnlocked($practice, $requirement)) {
            abort(403, 'Este paso está bloqueado. Aprueba primero el paso anterior del informe.');
        }

        $file = $request->file('file');
        $path = $file->store("practices/{$practice->id}/documents", 'public');

        $document = Document::create([
            'practice_id' => $practice->id,
            'uploaded_by' => Auth::id(),
            'type' => $data['type'],
            'title' => $data['title'],
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
        ]);

        if ($requirement) {
            $requirement->update(['document_id' => $document->id]);
        }

        return back()->with('status', 'Documento subido correctamente.');
    }

    public function download(Document $document)
    {
        $this->authorizePractice($document->practice);

        if (! Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'El archivo ya no existe.');
        }

        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }

    public function destroy(Document $document)
    {
        $this->authorizePractice($document->practice);

        if (! Auth::user()->isAdmin() && $document->uploaded_by !== Auth::id()) {
            abort(403);
        }

        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return back()->with('status', 'Documento eliminado.');
    }

    private function authorizePractice(Practice $practice): void
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return;
        }

        if ($user->isStudent() && $practice->student_id === $user->student?->id) {
            return;
        }

        if ($user->isAcademicTutor() && $practice->academic_tutor_id === $user->tutor?->id) {
            return;
        }

        abort(403);
    }
}
