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
    /**
     * Mengambil profil talenta pengguna yang sedang login.
     */
    private function getTalentProfile()
    {
        $profile = Auth::user()->talentProfile;

        if (!$profile) {
            return redirect()->route('talent-profile.create')
                ->with('error', 'Lengkapi profil talenta terlebih dahulu.');
        }

        return $profile;
    }

    /**
     * Memastikan sertifikat merupakan milik pengguna.
     */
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

    /**
     * Menampilkan daftar sertifikat.
     */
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

    /**
     * Menampilkan formulir tambah sertifikat.
     */
    public function create(): View|RedirectResponse
    {
        $profile = $this->getTalentProfile();

        if ($profile instanceof RedirectResponse) {
            return $profile;
        }

        return view('certifications.create');
    }

    /**
     * Menyimpan sertifikat baru.
     */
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
                ->store('certifications', 'local');
        }

        $profile->certifications()->create($validated);

        return redirect()->route('certifications.index')
            ->with('success', 'Sertifikat berhasil ditambahkan.');
    }

    /**
     * Mengunduh file sertifikat secara privat.
     */
    public function downloadFile(Certification $certification)
    {
        $this->authorizeCertification($certification);

        $path = $certification->file_sertifikat;

        abort_unless(
            $path,
            404,
            'File sertifikat tidak ditemukan.'
        );

        // Periksa penyimpanan privat terlebih dahulu.
        if (Storage::disk('local')->exists($path)) {
            return Storage::disk('local')->download(
                $path,
                'sertifikat-' . $certification->id . '.' .
                pathinfo($path, PATHINFO_EXTENSION)
            );
        }

        // Fallback untuk file lama di public disk.
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->download(
                $path,
                'sertifikat-' . $certification->id . '.' .
                pathinfo($path, PATHINFO_EXTENSION)
            );
        }

        abort(404, 'File sertifikat tidak ditemukan.');
    }

    /**
     * Menampilkan formulir edit sertifikat.
     */
    public function edit(Certification $certification): View
    {
        $this->authorizeCertification($certification);

        return view('certifications.edit', compact('certification'));
    }

    /**
     * Memperbarui sertifikat.
     */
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
            $oldPath = $certification->file_sertifikat;

            $newPath = $request
                ->file('file_sertifikat')
                ->store('certifications', 'local');

            if (!$newPath) {
                return back()->with(
                    'error',
                    'File sertifikat gagal disimpan.'
                );
            }

            $validated['file_sertifikat'] = $newPath;

            $certification->update($validated);

            // Hapus file lama setelah file baru berhasil disimpan.
            if ($oldPath) {
                Storage::disk('local')->delete($oldPath);
                Storage::disk('public')->delete($oldPath);
            }
        } else {
            $certification->update($validated);
        }

        return redirect()->route('certifications.index')
            ->with('success', 'Sertifikat berhasil diperbarui.');
    }

    /**
     * Menghapus sertifikat.
     */
    public function destroy(Certification $certification): RedirectResponse
    {
        $this->authorizeCertification($certification);

        if ($certification->file_sertifikat) {
            Storage::disk('local')->delete(
                $certification->file_sertifikat
            );

            Storage::disk('public')->delete(
                $certification->file_sertifikat
            );
        }

        $certification->delete();

        return redirect()->route('certifications.index')
            ->with('success', 'Sertifikat berhasil dihapus.');
    }
}
