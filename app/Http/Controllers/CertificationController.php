<?php
namespace App\Http\Controllers;

use App\Models\Certification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CertificationController extends Controller
{
    private function getTalentProfile()
    {
        $profile = Auth::user()->talentProfile;

        if (!$profile) {
            return redirect()->route('talent-profile.create')
                ->with('error', 'Lengkapi profil talenta terlebih dahulu.');
        }

        return $profile;
    }

    public function index(): View|RedirectResponse
    {
        $profile = $this->getTalentProfile();

        if ($profile instanceof RedirectResponse) {
            return $profile;
        }

        $certifications = $profile->certifications()
            ->latest()
            ->get();

        return view('certifications.index', compact('certifications'));
    }

    public function create(): View|RedirectResponse
    {
        $profile = $this->getTalentProfile();

        if ($profile instanceof RedirectResponse) {
            return $profile;
        }

        return view('certifications.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $profile = $this->getTalentProfile();

        if ($profile instanceof RedirectResponse) {
            return $profile;
        }

        $validated = $request->validate([
            'nama_sertifikat' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tanggal_terbit' => 'nullable|date',
            'tanggal_kedaluwarsa' => 'nullable|date|after_or_equal:tanggal_terbit',
            'credential_id' => 'nullable|string|max:255',
            'credential_url' => 'nullable|url|max:255',
            'file_sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file_sertifikat')) {
            $validated['file_sertifikat'] = $request
                ->file('file_sertifikat')
                ->store('certifications', 'public');
        }

        $profile->certifications()->create($validated);

        return redirect()->route('certifications.index')
            ->with('success', 'Sertifikat berhasil ditambahkan.');
    }

    public function edit(Certification $certification): View
    {
        $this->authorizeCertification($certification);

        return view('certifications.edit', compact('certification'));
    }

    public function update(
        Request $request,
        Certification $certification
    ): RedirectResponse {
        $this->authorizeCertification($certification);

        $validated = $request->validate([
            'nama_sertifikat' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tanggal_terbit' => 'nullable|date',
            'tanggal_kedaluwarsa' => 'nullable|date|after_or_equal:tanggal_terbit',
            'credential_id' => 'nullable|string|max:255',
            'credential_url' => 'nullable|url|max:255',
            'file_sertifikat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('file_sertifikat')) {
            if ($certification->file_sertifikat) {
                Storage::disk('public')->delete(
                    $certification->file_sertifikat
                );
            }

            $validated['file_sertifikat'] = $request
                ->file('file_sertifikat')
                ->store('certifications', 'public');
        }

        $certification->update($validated);

        return redirect()->route('certifications.index')
            ->with('success', 'Sertifikat berhasil diperbarui.');
    }

    public function destroy(Certification $certification): RedirectResponse
    {
        $this->authorizeCertification($certification);

        if ($certification->file_sertifikat) {
            Storage::disk('public')->delete(
                $certification->file_sertifikat
            );
        }

        $certification->delete();

        return redirect()->route('certifications.index')
            ->with('success', 'Sertifikat berhasil dihapus.');
    }

    private function authorizeCertification(
        Certification $certification
    ): void {
        $profile = Auth::user()->talentProfile;

        abort_unless(
            $profile && $certification->talent_profile_id == $profile->id,
            403,
            'Kamu tidak memiliki akses ke sertifikat ini.'
        );
    }
}
