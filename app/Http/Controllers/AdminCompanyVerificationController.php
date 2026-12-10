<?php
namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminCompanyVerificationController extends Controller
{
    private function checkAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin_prodi',
            403,
            'Akses hanya untuk Admin Prodi.'
        );
    }

    public function index()
    {
        $this->checkAdmin();

        $companies = Company::with('user')
            ->orderByRaw("CASE WHEN status_verifikasi = 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(10);

        $totalCompanies = Company::count();
        $pendingCompanies = Company::where(
            'status_verifikasi',
            'pending'
        )->count();

        $verifiedCompanies = Company::where(
            'status_verifikasi',
            'verified'
        )->count();

        $rejectedCompanies = Company::where(
            'status_verifikasi',
            'rejected'
        )->count();

        return view('admin.companies.index', compact(
            'companies',
            'totalCompanies',
            'pendingCompanies',
            'verifiedCompanies',
            'rejectedCompanies'
        ));
    }

    public function update(Request $request, Company $company)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'status_verifikasi' => [
                'required',
                'in:verified,rejected',
            ],
        ]);

        $company->update([
            'status_verifikasi' => $validated['status_verifikasi'],
        ]);

        $message = $validated['status_verifikasi'] === 'verified'
            ? 'Perusahaan berhasil diverifikasi.'
            : 'Perusahaan berhasil ditolak.';

        return redirect()
            ->route('admin.companies.index')
            ->with('success', $message);
    }
}
