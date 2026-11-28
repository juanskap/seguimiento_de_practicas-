<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    private const AGREEMENT_STATUSES = ['firmado', 'en_proceso', 'sin_convenio'];

    public function index(Request $request)
    {
        $status = $request->get('agreement_status');
        $query = Company::withCount('practices')->with('supervisor');

        if (in_array($status, self::AGREEMENT_STATUSES, true)) {
            $query->where('agreement_status', $status);
        }

        $companies = $query->latest()->paginate(15)->withQueryString();

        return view('companies.index', compact('companies', 'status'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $company = Company::create($data);
        $this->syncSupervisor($company, $data);

        return redirect()->route('companies.index')->with('status', 'Empresa registrada.');
    }

    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $data = $request->validate($this->rules($company));
        $company->update($data);
        $this->syncSupervisor($company, $data);

        return redirect()->route('companies.index')->with('status', 'Empresa actualizada.');
    }

    public function destroy(Company $company)
    {
        if ($company->practices()->exists()) {
            return back()->withErrors(['error' => 'No se puede eliminar: la empresa tiene prácticas asociadas.']);
        }

        $company->supervisors()->delete();
        $company->delete();

        return redirect()->route('companies.index')->with('status', 'Empresa eliminada.');
    }

    private function rules(?Company $company = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'ruc' => ['nullable', 'string', 'max:20', 'unique:companies,ruc,' . $company?->id],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'canton' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'economic_activity' => ['nullable', 'string'],
            'legal_representative' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'agreement_status' => ['required', 'in:' . implode(',', self::AGREEMENT_STATUSES)],
            'agreement_number' => ['nullable', 'string', 'max:50'],
            'agreement_date' => ['nullable', 'date'],
            'agreement_notes' => ['nullable', 'string'],
            'capacity' => ['required', 'integer', 'min:1', 'max:10'],
            'is_active' => ['boolean'],

            'supervisor_name' => ['nullable', 'string', 'max:255', 'required_if:agreement_status,firmado'],
            'supervisor_document' => [
                'nullable',
                'string',
                'max:30',
                'unique:tutors,document_number,' . ($company?->supervisor?->id ?? 'NULL'),
            ],
            'supervisor_position' => ['nullable', 'string', 'max:150'],
            'supervisor_email' => ['nullable', 'email', 'max:255'],
            'supervisor_phone' => ['nullable', 'string', 'max:30'],
        ];
    }

    private function syncSupervisor(Company $company, array $data): void
    {
        $values = [
            'name' => $data['supervisor_name'] ?? null,
            'document_number' => $data['supervisor_document'] ?? null,
            'position' => $data['supervisor_position'] ?? null,
            'email' => $data['supervisor_email'] ?? null,
            'phone' => $data['supervisor_phone'] ?? null,
            'user_id' => null,
            'can_tutor' => false,
        ];

        if (! array_filter($values, fn ($value) => $value !== null && $value !== '')) {
            return;
        }

        $company->supervisors()->updateOrCreate(['tutor_type' => 'empresarial'], $values);
    }
}
