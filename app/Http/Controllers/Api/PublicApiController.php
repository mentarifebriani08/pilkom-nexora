<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobVacancy;
use App\Models\Competency;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicApiController extends Controller
{
    /**
     * Format data lowongan untuk respons API publik.
     */
    private function formatVacancy(JobVacancy $vacancy): array
    {
        return [
            'id' => $vacancy->id,
            'judul_lowongan' => $vacancy->judul_lowongan,
            'deskripsi' => $vacancy->deskripsi,
            'kualifikasi' => $vacancy->kualifikasi,
            'jenis_pekerjaan' => $vacancy->jenis_pekerjaan,
            'lokasi' => $vacancy->lokasi,
            'tanggal_publikasi' => $vacancy->tanggal_publikasi?->format('Y-m-d'),
            'batas_lamaran' => $vacancy->batas_lamaran?->format('Y-m-d'),

            'perusahaan' => $vacancy->company ? [
                'nama_perusahaan' => $vacancy->company->nama_perusahaan,
                'bidang_industri' => $vacancy->company->bidang_industri,
                'alamat' => $vacancy->company->alamat,
            ] : null,

            'kompetensi' => $vacancy->competencies->map(function ($competency) {
                return [
                    'id' => $competency->id,
                    'nama_kompetensi' => $competency->nama_kompetensi,
                    'kategori' => $competency->kategori,
                    'tingkat_dibutuhkan' => $competency->pivot->required_level,
                    'wajib' => (bool) $competency->pivot->is_mandatory,
                ];
            })->values()->all(),
        ];
    }

    /**
     * API daftar lowongan publik.
     */
    public function vacancies(Request $request): JsonResponse
    {
        $query = JobVacancy::with([
            'company:id,nama_perusahaan,bidang_industri,alamat',
            'competencies:id,nama_kompetensi,kategori',
        ])
        ->where('status', 'published')
        ->where(function ($query) {
            $query->whereNull('batas_lamaran')
                ->orWhereDate('batas_lamaran', '>=', today());
        });

        if ($request->filled('search')) {
            $search = $request->query('search');

            $query->where(function ($q) use ($search) {
                $q->where('judul_lowongan', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhereHas('company', function ($companyQuery) use ($search) {
                        $companyQuery->where(
                            'nama_perusahaan',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        if ($request->filled('jenis_pekerjaan')) {
            $query->where(
                'jenis_pekerjaan',
                $request->query('jenis_pekerjaan')
            );
        }

        $vacancies = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar lowongan berhasil diambil.',
            'data' => $vacancies->getCollection()
                ->map(fn ($vacancy) => $this->formatVacancy($vacancy))
                ->values(),

            'pagination' => [
                'current_page' => $vacancies->currentPage(),
                'last_page' => $vacancies->lastPage(),
                'per_page' => $vacancies->perPage(),
                'total' => $vacancies->total(),
            ],
        ]);
    }

    /**
     * API detail lowongan publik.
     */
    public function vacancyDetail(int $id): JsonResponse
    {
        $vacancy = JobVacancy::with([
            'company:id,nama_perusahaan,bidang_industri,alamat',
            'competencies:id,nama_kompetensi,kategori',
        ])
        ->where('status', 'published')
        ->where(function ($query) {
            $query->whereNull('batas_lamaran')
                ->orWhereDate('batas_lamaran', '>=', today());
        })
        ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail lowongan berhasil diambil.',
            'data' => $this->formatVacancy($vacancy),
        ]);
    }

    /**
     * API daftar kompetensi.
     */
    public function competencies(): JsonResponse
    {
        $competencies = Competency::query()
            ->select('id', 'nama_kompetensi', 'kategori', 'deskripsi')
            ->orderBy('nama_kompetensi')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar kompetensi berhasil diambil.',
            'data' => $competencies,
            'total' => $competencies->count(),
        ]);
    }
}