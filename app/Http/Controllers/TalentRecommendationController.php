<?php
namespace App\Http\Controllers;

use App\Models\JobVacancy;
use App\Models\TalentProfile;
use App\Services\TalentMatchingService;
use Illuminate\Support\Facades\Auth;

class TalentRecommendationController extends Controller
{
    public function index(TalentMatchingService $matchingService)
    {
        abort_unless(Auth::user()->role === 'talenta', 403);

        $talentProfile = TalentProfile::with('competencies')
            ->where('user_id', Auth::id())
            ->first();

        if (!$talentProfile) {
            return redirect()
                ->route('talent-profile.index')
                ->with(
                    'warning',
                    'Lengkapi profil talenta terlebih dahulu untuk melihat rekomendasi karier.'
                );
        }

        $vacancies = JobVacancy::with([
                'company',
                'competencies'
            ])
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('batas_lamaran')
                    ->orWhereDate('batas_lamaran', '>=', now()->toDateString());
            })
            ->latest()
            ->get();

        $recommendations = [];

        foreach ($vacancies as $vacancy) {
            $analysis = $matchingService->analyze(
                $talentProfile,
                $vacancy
            );

            $recommendations[] = [
                'vacancy' => $vacancy,
                'analysis' => $analysis,
            ];
        }

        $recommendations = collect($recommendations)
            ->sortByDesc(function ($item) {
                return $item['analysis']['score'] ?? 0;
            })
            ->values();

        return view(
            'talent-recommendations.index',
            compact('talentProfile', 'recommendations')
        );
    }
}
