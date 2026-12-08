<?php
namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Competency;
use App\Models\JobVacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JobVacancyController extends Controller
{
    /**
     * Memastikan pengguna adalah perusahaan.
     */
    private function checkCompanyRole(): void
    {
        abort_unless(
            Auth::user()->role === 'perusahaan',
            403,
            'Akses hanya untuk akun perusahaan.'
        );
    }

    /**
     * Mengambil profil perusahaan milik pengguna login.
     */
    private function getOwnCompany(): Company
    {
        $company = Company::where('user_id', Auth::id())->first();

        abort_unless(
            $company,
            404,
            'Profil perusahaan belum tersedia.'
        );

        return $company;
    }

    /**
     * Mengambil lowongan milik perusahaan sendiri.
     */
    private function getOwnVacancy(int $id): JobVacancy
    {
        return JobVacancy::where(
            'company_id',
            $this->getOwnCompany()->id
        )->findOrFail($id);
    }

    /**
     * Menampilkan daftar lowongan perusahaan.
     */
    public function index()
    {
        $this->checkCompanyRole();

        $company = Company::where('user_id', Auth::id())->first();

        $vacancies = $company
            ? $company->jobVacancies()->latest()->paginate(10)
            : collect();

        return view('vacancies.index', compact(
            'vacancies',
            'company'
        ));
    }

    /**
     * Menampilkan form tambah lowongan.
     */
    public function create()
    {
        $this->checkCompanyRole();

        $company = $this->getOwnCompany();

        $competencies = Competency::orderBy(
            'nama_kompetensi'
        )->get();

        return view('vacancies.create', compact(
            'competencies',
            'company'
        ));
    }

    /**
     * Menyimpan lowongan baru.
     */
    public function store(Request $request)
    {
        $this->checkCompanyRole();

        $company = $this->getOwnCompany();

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
            'tanggal_publikasi' => 'nullable|date',

            'batas_lamaran' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],

            'status' => [
                'required',
                Rule::in(['draft', 'published']),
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

                'tanggal_publikasi' =>
                    $validated['status'] === 'published'
                        ? ($validated['tanggal_publikasi'] ?? now()->toDateString())
                        : ($validated['tanggal_publikasi'] ?? null),

                'batas_lamaran' => $validated['batas_lamaran'] ?? null,
                'status' => $validated['status'],
            ]);

            $this->syncCompetencies(
                $vacancy,
                $validated['competencies'] ?? []
            );
        });

        return redirect()
            ->route('vacancies.index')
            ->with('success', 'Lowongan berhasil dibuat.');
    }

    /**
     * Menampilkan form edit lowongan.
     */
    public function edit(int $id)
    {
        $this->checkCompanyRole();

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
     * Memperbarui lowongan.
     */
    public function update(Request $request, int $id)
    {
        $this->checkCompanyRole();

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
            'tanggal_publikasi' => 'nullable|date',

            'batas_lamaran' => [
                'nullable',
                'date',
                'after_or_equal:today',
            ],

            'status' => [
                'required',
                Rule::in([
                    'draft',
                    'published',
                    'closed',
                ]),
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

                'tanggal_publikasi' =>
                    $validated['status'] === 'published'
                        ? (
                            $validated['tanggal_publikasi']
                            ?? $vacancy->tanggal_publikasi
                            ?? now()->toDateString()
                        )
                        : ($validated['tanggal_publikasi'] ?? null),

                'batas_lamaran' => $validated['batas_lamaran'] ?? null,
                'status' => $validated['status'],
            ]);

            $this->syncCompetencies(
                $vacancy,
                $validated['competencies'] ?? []
            );
        });

        return redirect()
            ->route('vacancies.index')
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    /**
     * Menghapus lowongan.
     */
    public function destroy(int $id)
    {
        $this->checkCompanyRole();

        $vacancy = $this->getOwnVacancy($id);

        $hasApplications = DB::table('applications')
            ->where('job_vacancy_id', $id)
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
            return !empty($item['id']);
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

            if (empty($item['id'])) {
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
