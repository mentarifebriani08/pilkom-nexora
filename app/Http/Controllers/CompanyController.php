<?php
namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    private function checkCompanyRole(): void
    {
        abort_unless(
            Auth::user()->role === 'perusahaan',
            403,
            'Akses hanya untuk akun perusahaan.'
        );
    }

    private function getOwnCompany(): Company
    {
        $company = Company::where('user_id', Auth::id())->first();

        abort_unless($company, 404, 'Profil perusahaan belum tersedia.');

        return $company;
    }

    public function index()
    {
        $this->checkCompanyRole();

        $company = Company::where('user_id', Auth::id())->first();

        return view('companies.index', compact('company'));
    }

    public function create()
    {
        $this->checkCompanyRole();

        $existingCompany = Company::where('user_id', Auth::id())->exists();

        if ($existingCompany) {
            return redirect()->route('companies.index');
        }

        return view('companies.create');
    }

    public function store(Request $request)
    {
        $this->checkCompanyRole();

        if (Company::where('user_id', Auth::id())->exists()) {
            return redirect()->route('companies.index')
                ->with('error', 'Profil perusahaan sudah tersedia.');
        }

        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'bidang_industri' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'logo' => 'nullable|url|max:255',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status_verifikasi'] = 'pending';

        Company::create($validated);

        return redirect()->route('companies.index')
            ->with('success', 'Profil perusahaan berhasil dibuat.');
    }

    public function edit()
    {
        $this->checkCompanyRole();

        $company = $this->getOwnCompany();

        return view('companies.edit', compact('company'));
    }

    public function update(Request $request)
    {
        $this->checkCompanyRole();

        $company = $this->getOwnCompany();

        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'bidang_industri' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'logo' => 'nullable|url|max:255',
        ]);

        $company->update($validated);

        return redirect()->route('companies.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy()
    {
        $this->checkCompanyRole();

        $company = $this->getOwnCompany();
        $company->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}
