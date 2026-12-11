<?php
namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Competency;
use App\Models\JobVacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;

class JobVacancyController extends Controller
{
    /**
     * Memastikan pengguna adalah perusahaan.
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
     * Mengambil profil perusahaan milik pengguna login.
     */
    private function getOwnCompany(): Company
    {
        return Company::where('user_id', Auth::id())->firstOrFail();
    }

    /**
     * Memastikan perusahaan sudah diverifikasi.
     */
    private function verifiedCompanyRedirect(Company $company): ?RedirectResponse
    {
        if ($company->status_verifikasi !== 'verified') {
            return redirect()
                ->route('companies.index')
                ->with(
                    'error',
                    'Perusahaan harus terverifikasi oleh Admin Prodi sebelum dapat mengelola lowongan.'
                );
        }

        return null;
    }

    /**
     * Mengambil lowongan milik perusahaan sendiri.
     */
    private function getOwnVacancy(int $id): JobVacancy
    {
        $company = $this->getOwnCompany();

        return JobVacancy::where(
            'company_id',
            $company->id
        )->findOrFail($id);
    }

    /**
     * Menampilkan daftar lowongan perusahaan.
     */
    public function index()
    {
        $this->checkCompanyRole();

        $company = Company::where('user_id', Auth::id())->first();

        // Mengambil lowongan milik perusahaan yang sedang login.
        $vacancyQuery = $company
            ? $company->jobVacancies()
            : JobVacancy::whereRaw('1 = 0');

        // Menghitung statistik lowongan.
        $totalVacancies = (clone $vacancyQuery)->count();

        $draftVacancies = (clone $vacancyQuery)
            ->where('status', 'draft')
            ->count();

        $publishedVacancies = (clone $vacancyQuery)
            ->where('status', 'published')
            ->count();

        $closedVacancies = (clone $vacancyQuery)
            ->where('status', 'closed')
            ->count();

        // Mengambil daftar lowongan.
        $vacancies = $vacancyQuery
            ->latest()
            ->paginate(10);

        return view('vacancies.index', compact(
            'vacancies',
            'company',
            'totalVacancies',
            'draftVacancies',
            'publishedVacancies',
            'closedVacancies'
        ));
    }

    /**
     * Menampilkan form tambah lowongan.
     */
    public function create()
    {
        $this->checkCompanyRole();

        $company = $this->getOwnCompany();

        if ($redirect = $this->verifiedCompanyRedirect($company)) {
            return $redirect;
        }

        $competencies = Competency::orderBy(
            'nama_kompetensi'
        )->get();

        return view('vacancies.create', compact(
            'competencies',
            'company'
        ));
    }

    /**
     * Menyimpan lowongan baru sebagai menunggu verifikasi.
     */
    public function store(Request $request)
    {
        $this->checkCompanyRole();

        $company = $this->getOwnCompany();

        if ($redirect = $this->verifiedCompanyRedirect($company)) {
            return $redirect;
        }

        $validated = $request->validate([
            'judul_lowongan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kualifikasi' => 'nullable|string',

            'jenis_pekerjaan' => [
                'required',
                Rule::in([
                    'full_time',
                    'part_time',
                    'internship',
                    'freelance',
                ]),
            ],

            'lokasi' => 'nullable|string|max:255',

            'batas_lamaran' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],

            'competencies' => 'nullable|array',
            'competencies.*.id' => 'nullable|exists:competencies,id',

            'competencies.*.level' => [
                'nullable',
                Rule::in([
                    'beginner',
                    'intermediate',
                    'advanced',
                    'expert',
                ]),
            ],

            'competencies.*.mandatory' => 'nullable|boolean',
        ]);

        $this->validateCompetencySelection(
            $validated['competencies'] ?? []
        );

        DB::transaction(function () use ($validated, $company) {
            $vacancy = $company->jobVacancies()->create([
                'judul_lowongan' => $validated['judul_lowongan'],
                'deskripsi' => $validated['deskripsi'],
                'kualifikasi' => $validated['kualifikasi'] ?? null,
                'jenis_pekerjaan' => $validated['jenis_pekerjaan'],
                'lokasi' => $validated['lokasi'] ?? null,

                'tanggal_publikasi' => null,
                'batas_lamaran' => $validated['batas_lamaran'] ?? null,
                'status' => 'draft',

                'status_verifikasi' => 'pending',
                'catatan_verifikasi' => null,
            ]);

            $this->syncCompetencies(
                $vacancy,
                $validated['competencies'] ?? []
            );
        });

        return redirect()
            ->route('vacancies.index')
            ->with(
                'success',
                'Lowongan berhasil dikirim dan sedang menunggu verifikasi Admin Prodi.'
            );
    }

    /**
     * Menampilkan form edit lowongan.
     */
    public function edit(int $id)
    {
        $this->checkCompanyRole();

        $company = $this->getOwnCompany();

        if ($redirect = $this->verifiedCompanyRedirect($company)) {
            return $redirect;
        }

        $vacancy = $this->getOwnVacancy($id);

        $competencies = Competency::orderBy(
            'nama_kompetensi'
        )->get();

        $selectedCompetencies = $vacancy->competencies->keyBy('id');

        return view('vacancies.edit', compact(
            'vacancy',
            'competencies',
            'selectedCompetencies'
        ));
    }

    /**
     * Memperbarui lowongan dan mengirimkannya
     * kembali untuk verifikasi Admin.
     */
    public function update(Request $request, int $id)
    {
        $this->checkCompanyRole();

        $company = $this->getOwnCompany();

        if ($redirect = $this->verifiedCompanyRedirect($company)) {
            return $redirect;
        }

        $vacancy = $this->getOwnVacancy($id);

        $validated = $request->validate([
            'judul_lowongan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kualifikasi' => 'nullable|string',

            'jenis_pekerjaan' => [
                'required',
                Rule::in([
                    'full_time',
                    'part_time',
                    'internship',
                    'freelance',
                ]),
            ],

            'lokasi' => 'nullable|string|max:255',

            'batas_lamaran' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],

            'competencies' => 'nullable|array',
            'competencies.*.id' => 'nullable|exists:competencies,id',

            'competencies.*.level' => [
                'nullable',
                Rule::in([
                    'beginner',
                    'intermediate',
                    'advanced',
                    'expert',
                ]),
            ],

            'competencies.*.mandatory' => 'nullable|boolean',
        ]);

        $this->validateCompetencySelection(
            $validated['competencies'] ?? []
        );

        DB::transaction(function () use ($validated, $vacancy) {
            $vacancy->update([
                'judul_lowongan' => $validated['judul_lowongan'],
                'deskripsi' => $validated['deskripsi'],
                'kualifikasi' => $validated['kualifikasi'] ?? null,
                'jenis_pekerjaan' => $validated['jenis_pekerjaan'],
                'lokasi' => $validated['lokasi'] ?? null,

                'tanggal_publikasi' => null,
                'batas_lamaran' => $validated['batas_lamaran'] ?? null,

                'status' => 'draft',
                'status_verifikasi' => 'pending',
                'catatan_verifikasi' => null,
            ]);

            $this->syncCompetencies(
                $vacancy,
                $validated['competencies'] ?? []
            );
        });

        return redirect()
            ->route('vacancies.index')
            ->with(
                'success',
                'Lowongan berhasil diperbarui dan diajukan kembali untuk verifikasi Admin Prodi.'
            );
    }

    /**
     * Menghapus lowongan.
     */
    public function destroy(int $id)
    {
        $this->checkCompanyRole();

        $vacancy = $this->getOwnVacancy($id);

        $hasApplications = DB::table('applications')
            ->where('job_vacancy_id', $vacancy->id)
            ->exists();

        if ($hasApplications) {
            return redirect()
                ->route('vacancies.index')
                ->with(
                    'error',
                    'Lowongan tidak dapat dihapus karena sudah memiliki lamaran.'
                );
        }

        $vacancy->delete();

        return redirect()
            ->route('vacancies.index')
            ->with('success', 'Lowongan berhasil dihapus.');
    }

    /**
     * Memeriksa kompetensi yang dipilih.
     */
    private function validateCompetencySelection(array $items): void
    {
        $selectedItems = array_filter($items, function ($item) {
            return is_array($item) && !empty($item['id']);
        });

        $ids = array_column($selectedItems, 'id');

        if (count($ids) !== count(array_unique($ids))) {
            abort(
                422,
                'Kompetensi yang sama tidak boleh dipilih lebih dari sekali.'
            );
        }
    }

    /**
     * Menyimpan relasi kompetensi lowongan.
     */
    private function syncCompetencies(
        JobVacancy $vacancy,
        array $items
    ): void {
        $syncData = [];

        foreach ($items as $item) {
            if (!is_array($item) || empty($item['id'])) {
                continue;
            }

            $syncData[$item['id']] = [
                'required_level' => $item['level'] ?? 'beginner',
                'is_mandatory' => !empty($item['mandatory']),
            ];
        }

        $vacancy->competencies()->sync($syncData);
    }
}
