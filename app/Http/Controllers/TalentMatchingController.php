<?php
namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\JobVacancy;
use App\Models\TalentProfile;
use App\Services\TalentMatchingService;
use Illuminate\Support\Facades\Auth;

class TalentMatchingController extends Controller
{
    private function getCompany(): Company
    {
        abort_unless(Auth::user()->role === 'perusahaan', 403);

        return Company::where('user_id', Auth::id())->firstOrFail();
    }

    /**
     * Menampilkan daftar lowongan perusahaan.
     */
    public function index()
    {
        $company = $this->getCompany();

        $vacancies = JobVacancy::where('company_id', $company->id)
            ->where('status', 'published')
            ->withCount('applications')
            ->latest()
            ->get();

        return view('talent-matching.index', compact('vacancies'));
    }

    /**
     * Menampilkan rekomendasi kandidat untuk suatu lowongan.
     */
    public function show(
        $id,
        TalentMatchingService $matchingService
    ) {
        $company = $this->getCompany();

        // Pastikan lowongan memang milik perusahaan yang login
        $vacancy = JobVacancy::where('company_id', $company->id)
            ->where('status', 'published')
            ->with('competencies')
            ->findOrFail($id);

        // Ambil seluruh profil talenta beserta kompetensinya
        $talentProfiles = TalentProfile::with([
            'user',
            'competencies',
        ])->get();

        $recommendations = [];

        foreach ($talentProfiles as $profile) {

            // Jangan masukkan akun tanpa data pengguna
            if (!$profile->user) {
                continue;
            }

            // Hitung kecocokan dan simpan hasilnya
            $analysis = $matchingService->calculateAndSave(
                $profile,
                $vacancy
            );

            $recommendations[] = [
                'profile' => $profile,
                'analysis' => $analysis,
            ];
        }

        // Urutkan kandidat berdasarkan skor tertinggi
        $recommendations = collect($recommendations)
            ->sortByDesc(function ($item) {
                return $item['analysis']['score'];
            })
            ->values();

        return view('talent-matching.show', compact(
            'vacancy',
            'recommendations'
        ));
    }
}
