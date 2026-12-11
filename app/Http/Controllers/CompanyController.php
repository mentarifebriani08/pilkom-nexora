<?php
namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    /**
     * Memastikan pengguna memiliki role perusahaan.
     */
    private function checkCompanyRole(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'perusahaan',
            403,
            'Akses hanya untuk akun perusahaan.'
        );
    }

    /**
     * Memastikan perusahaan yang diakses adalah milik akun login.
     */
    private function authorizeCompany(Company $company): void
    {
        $this->checkCompanyRole();

        abort_unless(
            (int) $company->user_id === (int) Auth::id(),
            403,
            'Kamu tidak memiliki akses ke profil perusahaan ini.'
        );
    }

    /**
     * Menampilkan profil perusahaan milik akun login.
     */
    public function index()
    {
        $this->checkCompanyRole();

        $company = Company::where('user_id', Auth::id())->first();

        return view('companies.index', compact('company'));
    }

    /**
     * Menampilkan formulir pembuatan profil perusahaan.
     */
    public function create()
    {
        $this->checkCompanyRole();

        if (Company::where('user_id', Auth::id())->exists()) {
            return redirect()
                ->route('companies.index')
                ->with('info', 'Profil perusahaan sudah tersedia.');
        }

        return view('companies.create');
    }

    /**
     * Menyimpan profil perusahaan baru.
     */
    public function store(Request $request)
    {
        $this->checkCompanyRole();

        if (Company::where('user_id', Auth::id())->exists()) {
            return redirect()
                ->route('companies.index')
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

        return redirect()
            ->route('companies.index')
            ->with('success', 'Profil perusahaan berhasil dibuat.');
    }

    /**
     * Menampilkan formulir edit profil perusahaan.
     */
    public function edit(Company $company)
    {
        $this->authorizeCompany($company);

        return view('companies.edit', compact('company'));
    }

    /**
     * Memperbarui profil perusahaan.
     */
    public function update(Request $request, Company $company)
    {
        $this->authorizeCompany($company);

        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'bidang_industri' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'logo' => 'nullable|url|max:255',
        ]);

        $company->update($validated);

        return redirect()
            ->route('companies.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    /**
     * Menghapus profil perusahaan.
     */
    public function destroy(Company $company)
    {
        $this->authorizeCompany($company);

        // Cegah penghapusan perusahaan yang masih memiliki lowongan.
        if ($company->jobVacancies()->exists()) {
            return redirect()
                ->route('companies.index')
                ->with(
                    'error',
                    'Profil perusahaan tidak dapat dihapus karena masih memiliki lowongan.'
                );
        }

        $company->delete();

        return redirect()
            ->route('companies.index')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}
