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

        $query = JobVacancy::with('company')
            ->latest();

        // Pencarian berdasarkan judul lowongan atau perusahaan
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

        // Filter berdasarkan status
        if (
            $request->filled('status') &&
            in_array($request->status, ['draft', 'published', 'closed'])
        ) {
            $query->where('status', $request->status);
        }

        $vacancies = $query->paginate(10)->withQueryString();

        // Statistik lowongan
        $totalVacancies = JobVacancy::count();
        $draftVacancies = JobVacancy::where('status', 'draft')->count();
        $publishedVacancies = JobVacancy::where('status', 'published')->count();
        $closedVacancies = JobVacancy::where('status', 'closed')->count();

        return view('admin.vacancies.index', compact(
            'vacancies',
            'totalVacancies',
            'draftVacancies',
            'publishedVacancies',
            'closedVacancies'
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
}
