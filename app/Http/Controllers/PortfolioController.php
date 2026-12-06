<?php
namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PortfolioController extends Controller
{
    // Menampilkan daftar portofolio
    public function index(): View|RedirectResponse
    {
        $profile = Auth::user()->talentProfile;

        if (!$profile) {
            return redirect()
                ->route('talent-profile.create')
                ->with('error', 'Lengkapi profil talenta terlebih dahulu.');
        }

        $portfolios = $profile->portfolios()
            ->latest()
            ->get();

        return view('portfolios.index', compact('portfolios'));
    }

    // Menampilkan form tambah portofolio
    public function create(): View|RedirectResponse
    {
        if (!Auth::user()->talentProfile) {
            return redirect()->route('talent-profile.create');
        }

        return view('portfolios.create');
    }

    // Menyimpan portofolio baru
    public function store(Request $request): RedirectResponse
    {
        $profile = Auth::user()->talentProfile;

        if (!$profile) {
            return redirect()->route('talent-profile.create');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'link_proyek' => 'nullable|url|max:255',
            'tahun_pengerjaan' => 'nullable|integer|min:2000|max:' . date('Y'),
            'teknologi' => 'nullable|string|max:255',
            'image_url' => 'nullable|url|max:255',
        ]);

        $profile->portfolios()->create($validated);

        return redirect()
            ->route('portfolios.index')
            ->with('success', 'Portofolio berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit(Portfolio $portfolio): View
    {
        $this->authorizePortfolio($portfolio);

        return view('portfolios.edit', compact('portfolio'));
    }

    // Memperbarui portofolio
    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $this->authorizePortfolio($portfolio);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'link_proyek' => 'nullable|url|max:255',
            'tahun_pengerjaan' => 'nullable|integer|min:2000|max:' . date('Y'),
            'teknologi' => 'nullable|string|max:255',
            'image_url' => 'nullable|url|max:255',
        ]);

        $portfolio->update($validated);

        return redirect()
            ->route('portfolios.index')
            ->with('success', 'Portofolio berhasil diperbarui!');
    }

    // Menghapus portofolio
    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $this->authorizePortfolio($portfolio);

        $portfolio->delete();

        return redirect()
            ->route('portfolios.index')
            ->with('success', 'Portofolio berhasil dihapus!');
    }

    // Memastikan portofolio milik pengguna yang sedang login
    private function authorizePortfolio(Portfolio $portfolio): void
    {
        abort_unless(
            $portfolio->talent_profile_id === Auth::user()->talentProfile?->id,
            403,
            'Kamu tidak memiliki akses ke portofolio ini.'
        );
    }
}
