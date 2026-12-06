<?php
namespace App\Http\Controllers;

use App\Models\TalentProfile;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TalentProfileController extends Controller
{
    public function index(): View
    {
        $profile = TalentProfile::where('user_id', auth()->id())->first();

        return view('talent-profile.index', compact('profile'));
    }

    public function create(): View|RedirectResponse
    {
        $profile = TalentProfile::where('user_id', auth()->id())->first();

        if ($profile) {
            return redirect()->route('talent-profile.edit');
        }

        return view('talent-profile.create');
    }

    public function store(Request $request): RedirectResponse
    {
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

    public function edit(): View|RedirectResponse
    {
        $profile = TalentProfile::where('user_id', auth()->id())->first();

        if (!$profile) {
            return redirect()->route('talent-profile.create');
        }

        return view('talent-profile.edit', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = TalentProfile::where('user_id', auth()->id())->firstOrFail();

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
