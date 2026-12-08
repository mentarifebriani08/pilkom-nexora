<?php
namespace App\Http\Controllers;

use App\Models\JobVacancy;
use App\Models\TalentProfile;
use App\Services\TalentMatchingService;
use Illuminate\Support\Facades\Auth;

class SkillGapAnalysisController extends Controller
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
                    'Lengkapi profil dan kompetensi terlebih dahulu untuk menggunakan Skill Gap Analysis.'
                );
        }

        $vacancies = JobVacancy::with(['company', 'competencies'])
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('batas_lamaran')
                    ->orWhereDate(
                        'batas_lamaran',
                        '>=',
                        now()->toDateString()
                    );
            })
            ->latest()
            ->get();

        $analyses = [];

        foreach ($vacancies as $vacancy) {
            $result = $matchingService->analyze(
                $talentProfile,
                $vacancy
            );

            $analyses[] = [
                'vacancy' => $vacancy,
                'analysis' => $result,
            ];
        }

        $analyses = collect($analyses)
            ->sortBy(function ($item) {
                return count($item['analysis']['skill_gaps']);
            })
            ->values();

        $totalGaps = $analyses->sum(function ($item) {
            return count($item['analysis']['skill_gaps']);
        });

        $totalRequired = $analyses->sum(function ($item) {
            return $item['analysis']['total_required'];
        });

        return view(
            'skill-gap-analysis.index',
            compact(
                'talentProfile',
                'analyses',
                'totalGaps',
                'totalRequired'
            )
        );
    }
}
