<?php
namespace App\Http\Controllers;

use App\Models\JobVacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminVacancyController extends Controller
{
    /**
     * Memastikan hanya Admin Prodi yang dapat mengakses halaman.
     */
    private function checkAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin_prodi',
            403,
            'Akses hanya untuk Admin Prodi.'
        );
    }

    /**
     * Menampilkan daftar lowongan kerja.
     */
    public function index(Request $request)
    {
        $this->checkAdmin();

        $query = JobVacancy::with('company')->latest();

        // Pencarian berdasarkan judul atau perusahaan.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul_lowongan', 'like', "%{$search}%")
                    ->orWhereHas('company', function ($companyQuery) use ($search) {
                        $companyQuery->where(
                            'nama_perusahaan',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        // Filter status publikasi.
        if (
            $request->filled('status') &&
            in_array($request->status, ['draft', 'published', 'closed'])
        ) {
            $query->where('status', $request->status);
        }

        // Filter status verifikasi.
        if (
            $request->filled('status_verifikasi') &&
            in_array(
                $request->status_verifikasi,
                ['pending', 'approved', 'rejected']
            )
        ) {
            $query->where(
                'status_verifikasi',
                $request->status_verifikasi
            );
        }

        $vacancies = $query->paginate(10)->withQueryString();

        // Statistik lowongan.
        $totalVacancies = JobVacancy::count();
        $draftVacancies = JobVacancy::where('status', 'draft')->count();
        $publishedVacancies = JobVacancy::where('status', 'published')->count();
        $closedVacancies = JobVacancy::where('status', 'closed')->count();

        $pendingVerification = JobVacancy::where(
            'status_verifikasi',
            'pending'
        )->count();

        return view('admin.vacancies.index', compact(
            'vacancies',
            'totalVacancies',
            'draftVacancies',
            'publishedVacancies',
            'closedVacancies',
            'pendingVerification'
        ));
    }

    /**
     * Menampilkan detail satu lowongan kerja.
     */
    public function show(JobVacancy $vacancy)
    {
        $this->checkAdmin();

        $vacancy->load([
            'company',
            'competencies',
            'applications'
        ]);

        return view('admin.vacancies.show', compact('vacancy'));
    }

    /**
     * Menyetujui atau menolak lowongan.
     */
    public function verify(Request $request, JobVacancy $vacancy)
    {
        $this->checkAdmin();

        // Hanya lowongan yang menunggu verifikasi
        // yang dapat diproses.
        if ($vacancy->status_verifikasi !== 'pending') {
            return redirect()
                ->route('admin.vacancies.show', $vacancy->id)
                ->with(
                    'error',
                    'Lowongan ini sudah memiliki keputusan verifikasi.'
                );
        }

        // Validasi keputusan Admin.
        $validated = $request->validate([
            'status_verifikasi' => [
                'required',
                'in:approved,rejected',
            ],

            'catatan_verifikasi' => [
                'nullable',
                'required_if:status_verifikasi,rejected',
                'string',
                'max:2000',
            ],
        ], [
            'status_verifikasi.required' => 'Silakan pilih keputusan verifikasi.',
            'status_verifikasi.in' => 'Keputusan verifikasi tidak valid.',
            'catatan_verifikasi.required_if' => 'Catatan wajib diisi jika lowongan ditolak.',
            'catatan_verifikasi.max' => 'Catatan maksimal 2000 karakter.',
        ]);

        // Persetujuan hanya diberikan kepada perusahaan terverifikasi.
        $vacancy->loadMissing('company');

        if (
            $validated['status_verifikasi'] === 'approved' &&
            (!$vacancy->company ||
                $vacancy->company->status_verifikasi !== 'verified')
        ) {
            return redirect()
                ->route('admin.vacancies.show', $vacancy->id)
                ->with(
                    'error',
                    'Lowongan belum dapat disetujui karena perusahaan belum terverifikasi.'
                );
        }

        if ($validated['status_verifikasi'] === 'approved') {

            // SETUJUI LOWONGAN.
            $vacancy->update([
                'status_verifikasi' => 'approved',
                'catatan_verifikasi' => $validated['catatan_verifikasi'] ?? null,
                'status' => 'published',
                'tanggal_publikasi' => $vacancy->tanggal_publikasi
                    ?? today(),
            ]);

            return redirect()
                ->route('admin.vacancies.show', $vacancy->id)
                ->with(
                    'success',
                    'Lowongan berhasil disetujui dan dipublikasikan.'
                );
        }

        // TOLAK LOWONGAN.
        $vacancy->update([
            'status_verifikasi' => 'rejected',
            'catatan_verifikasi' => $validated['catatan_verifikasi'],
            'status' => 'draft',
        ]);

        return redirect()
            ->route('admin.vacancies.show', $vacancy->id)
            ->with(
                'success',
                'Lowongan ditolak. Catatan verifikasi berhasil disimpan.'
            );
    }
}
