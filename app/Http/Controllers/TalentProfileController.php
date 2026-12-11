<?php
namespace App\Http\Controllers;

use App\Models\TalentProfile;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TalentProfileController extends Controller
{
    /**
     * Menampilkan profil talenta milik pengguna yang sedang login.
     */
    public function index(): View
    {
        $profile = TalentProfile::where('user_id', auth()->id())->first();

        return view('talent-profile.index', compact('profile'));
    }

    /**
     * Menampilkan form pembuatan profil.
     */
    public function create(): View|RedirectResponse
    {
        $profile = TalentProfile::where('user_id', auth()->id())->first();

        if ($profile) {
            return redirect()->route('talent-profile.edit', $profile->id);
        }

        return view('talent-profile.create');
    }

    /**
     * Menyimpan profil talenta baru.
     */
    public function store(Request $request): RedirectResponse
    {
        // Pastikan pengguna belum memiliki profil.
        $existingProfile = TalentProfile::where(
            'user_id',
            auth()->id()
        )->first();

        if ($existingProfile) {
            return redirect()
                ->route('talent-profile.index')
                ->with('error', 'Kamu sudah memiliki profil talenta.');
        }

        $validated = $request->validate([
            'nim' => ['nullable', 'string', 'max:30'],
            'program_studi' => ['nullable', 'string', 'max:255'],
            'angkatan' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'headline' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
        ]);

        TalentProfile::create([
            ...$validated,
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('talent-profile.index')
            ->with('success', 'Profil talenta berhasil dibuat.');
    }

    /**
     * Menampilkan form edit profil.
     */
    public function edit($talent_profile): View
    {
        $profile = TalentProfile::where('user_id', auth()->id())
            ->findOrFail($talent_profile);

        return view('talent-profile.edit', compact('profile'));
    }

    /**
     * Memperbarui profil talenta.
     */
    public function update(
        Request $request,
        $talent_profile
    ): RedirectResponse {
        $profile = TalentProfile::where('user_id', auth()->id())
            ->findOrFail($talent_profile);

        $validated = $request->validate([
            'nim' => ['nullable', 'string', 'max:30'],
            'program_studi' => ['nullable', 'string', 'max:255'],
            'angkatan' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'headline' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
        ]);

        $profile->update($validated);

        return redirect()
            ->route('talent-profile.index')
            ->with('success', 'Profil talenta berhasil diperbarui.');
    }
}
