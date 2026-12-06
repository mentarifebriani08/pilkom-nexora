<?php
namespace App\Http\Controllers;

use App\Models\Competency;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CompetencyController extends Controller
{
    // Menampilkan daftar kompetensi milik talenta
    public function index(): View|RedirectResponse
    {
        $profile = auth()->user()->talentProfile;

        if (!$profile) {
            return redirect()->route('talent-profile.create');
        }

        $competencies = $profile->competencies()
            ->orderBy('kategori')
            ->orderBy('nama_kompetensi')
            ->get();

        return view('competencies.index', compact(
            'profile',
            'competencies'
        ));
    }

    // Menampilkan formulir tambah kompetensi
    public function create(): View|RedirectResponse
    {
        $profile = auth()->user()->talentProfile;

        if (!$profile) {
            return redirect()->route('talent-profile.create');
        }

        $availableCompetencies = Competency::whereNotIn(
            'id',
            $profile->competencies()->pluck('competencies.id')
        )
            ->orderBy('kategori')
            ->orderBy('nama_kompetensi')
            ->get();

        return view('competencies.create', compact(
            'availableCompetencies'
        ));
    }

    // Menyimpan kompetensi ke profil talenta
    public function store(Request $request): RedirectResponse
    {
        $profile = auth()->user()->talentProfile;

        if (!$profile) {
            return redirect()->route('talent-profile.create');
        }

        $validated = $request->validate([
            'competency_id' => [
                'required',
                'exists:competencies,id',
            ],
            'level' => [
                'required',
                'in:beginner,intermediate,advanced,expert',
            ],
            'keterangan' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $alreadyExists = $profile->competencies()
            ->where('competencies.id', $validated['competency_id'])
            ->exists();

        if ($alreadyExists) {
            return back()
                ->withErrors([
                    'competency_id' => 'Kompetensi ini sudah ditambahkan.'
                ])
                ->withInput();
        }

        $profile->competencies()->attach(
            $validated['competency_id'],
            [
                'level' => $validated['level'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]
        );

        return redirect()
            ->route('competencies.index')
            ->with('success', 'Kompetensi berhasil ditambahkan.');
    }

    // Menampilkan formulir edit kompetensi
    public function edit($id): View
    {
        $profile = auth()->user()->talentProfile;

        abort_unless($profile, 404);

        $talentCompetency = $profile->talentCompetencies()
            ->with('competency')
            ->findOrFail($id);

        // Mengambil katalog kompetensi untuk pilihan dropdown
        // Termasuk kompetensi yang sedang digunakan
        $availableCompetencies = Competency::orderBy('kategori')
            ->orderBy('nama_kompetensi')
            ->get();

        return view('competencies.edit', compact(
            'talentCompetency',
            'availableCompetencies'
        ));
    }

    // Memperbarui kompetensi
    public function update(Request $request, $id): RedirectResponse
    {
        $profile = auth()->user()->talentProfile;

        abort_unless($profile, 404);

        $talentCompetency = $profile->talentCompetencies()
            ->findOrFail($id);

        $validated = $request->validate([
            'competency_id' => [
                'required',
                'exists:competencies,id',
            ],
            'level' => [
                'required',
                'in:beginner,intermediate,advanced,expert',
            ],
            'keterangan' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        // Cek apakah kompetensi pilihan sudah digunakan
        // pada profil talenta yang sama
        $alreadyExists = $profile->talentCompetencies()
            ->where('competency_id', $validated['competency_id'])
            ->where('id', '!=', $talentCompetency->id)
            ->exists();

        if ($alreadyExists) {
            return back()
                ->withErrors([
                    'competency_id' => 'Kompetensi ini sudah ada di profilmu.'
                ])
                ->withInput();
        }

        // Perbarui data kompetensi pada tabel pivot
        $talentCompetency->update([
            'competency_id' => $validated['competency_id'],
            'level' => $validated['level'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('competencies.index')
            ->with('success', 'Kompetensi berhasil diperbarui.');
    }

    // Menghapus kompetensi dari profil talenta
    public function destroy($id): RedirectResponse
    {
        $profile = auth()->user()->talentProfile;

        abort_unless($profile, 404);

        $talentCompetency = $profile->talentCompetencies()
            ->findOrFail($id);

        $talentCompetency->delete();

        return redirect()
            ->route('competencies.index')
            ->with('success', 'Kompetensi berhasil dihapus.');
    }
}
