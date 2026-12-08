<?php
namespace App\Services;

use App\Models\TalentMatch;
use App\Models\TalentProfile;
use App\Models\JobVacancy;

class TalentMatchingService
{
    // Urutan level kompetensi
    private array $levelRanks = [
        'beginner' => 1,
        'intermediate' => 2,
        'advanced' => 3,
        'expert' => 4,
    ];

    /**
     * Menganalisis kecocokan talenta dengan lowongan.
     */
    public function analyze(
        TalentProfile $talentProfile,
        JobVacancy $jobVacancy
    ): array {

        // Ambil kompetensi yang dibutuhkan lowongan
        $requirements = $jobVacancy->competencies()->get();

        // Ambil kompetensi yang dimiliki talenta
        $talentCompetencies = $talentProfile
            ->competencies()
            ->get()
            ->keyBy('id');

        $totalWeight = 0;
        $matchedWeight = 0;
        $levelScoreTotal = 0;

        $matchedCompetencies = [];
        $skillGaps = [];

        foreach ($requirements as $requirement) {

            $competencyId = $requirement->id;

            $requiredLevel = $requirement->pivot->required_level;

            $isMandatory = (bool) $requirement->pivot->is_mandatory;

            // Kompetensi wajib memiliki bobot lebih besar
            $weight = $isMandatory ? 1.5 : 1.0;

            $totalWeight += $weight;

            // Cari apakah talenta memiliki kompetensi ini
            $talentCompetency = $talentCompetencies->get($competencyId);

            $requiredRank = $this->levelRanks[$requiredLevel] ?? 1;

            $talentLevel = $talentCompetency
                ? $talentCompetency->pivot->level
                : null;

            $talentRank = $talentLevel
                ? ($this->levelRanks[$talentLevel] ?? 1)
                : 0;

            // Ambil nama kompetensi tanpa mengasumsikan nama kolom tertentu
            $attributes = $requirement->getAttributes();

            $competencyName = $attributes['nama_kompetensi']
                ?? $attributes['nama']
                ?? $attributes['name']
                ?? 'Kompetensi #' . $competencyId;

            if ($talentCompetency) {

                $matchedWeight += $weight;

                // Level fit maksimal 100%
                $levelFit = min(
                    ($talentRank / $requiredRank) * 100,
                    100
                );

                $levelScoreTotal += $levelFit * $weight;

                $matchedCompetencies[] = [
                    'competency_id' => $competencyId,
                    'nama' => $competencyName,
                    'required_level' => $requiredLevel,
                    'talent_level' => $talentLevel,
                    'level_fit' => round($levelFit, 2),
                    'is_mandatory' => $isMandatory,
                ];

                // Level belum memenuhi persyaratan
                if ($talentRank < $requiredRank) {

                    $skillGaps[] = [
                        'competency_id' => $competencyId,
                        'nama' => $competencyName,
                        'required_level' => $requiredLevel,
                        'talent_level' => $talentLevel,
                        'is_mandatory' => $isMandatory,
                        'reason' => 'Level kompetensi belum memenuhi persyaratan.',
                    ];
                }

            } else {

                // Kompetensi belum dimiliki
                $skillGaps[] = [
                    'competency_id' => $competencyId,
                    'nama' => $competencyName,
                    'required_level' => $requiredLevel,
                    'talent_level' => null,
                    'is_mandatory' => $isMandatory,
                    'reason' => 'Kompetensi belum dimiliki.',
                ];
            }
        }

        // Hindari pembagian dengan nol
        if ($totalWeight <= 0) {
            return [
                'score' => 0,
                'coverage' => 0,
                'level_fit' => 0,
                'matched_competencies' => [],
                'skill_gaps' => [],
                'total_required' => 0,
                'total_matched' => 0,
                'message' => 'Lowongan belum memiliki persyaratan kompetensi.',
            ];
        }

        // Hitung coverage kompetensi
        $coverage = ($matchedWeight / $totalWeight) * 100;

        // Hitung kesesuaian level kemampuan
        $levelFit = $levelScoreTotal / $totalWeight;

        // Hitung skor akhir
        $matchScore = (0.70 * $coverage) + (0.30 * $levelFit);

        return [
            'score' => round($matchScore, 2),
            'coverage' => round($coverage, 2),
            'level_fit' => round($levelFit, 2),
            'matched_competencies' => $matchedCompetencies,
            'skill_gaps' => $skillGaps,
            'total_required' => $requirements->count(),
            'total_matched' => count($matchedCompetencies),
            'message' => 'Analisis kecocokan berhasil dilakukan.',
        ];
    }

    /**
     * Analisis sekaligus menyimpan hasil pencocokan.
     */
    public function calculateAndSave(
        TalentProfile $talentProfile,
        JobVacancy $jobVacancy
    ): array {

        $result = $this->analyze(
            $talentProfile,
            $jobVacancy
        );

        // Jangan simpan rekomendasi jika lowongan belum memiliki kompetensi
        if ($result['total_required'] === 0) {
            return $result;
        }

        // Simpan atau perbarui hasil matching
        $match = TalentMatch::updateOrCreate(
            [
                'user_id' => $talentProfile->user_id,
                'job_vacancy_id' => $jobVacancy->id,
            ],
            [
                'match_score' => $result['score'],
                'matched_at' => now(),
            ]
        );

        $result['match'] = $match;

        return $result;
    }
}
