<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\Company;

class PriorityScoringService
{
    public const IMPACT_WEIGHT = 3;
    public const URGENCY_WEIGHT = 3;
    public const ASSET_WEIGHT = 2;
    public const TIER_WEIGHT = 1;

    public const ASSET_CRITICALITY_MAP = [
        'Network'  => 3,
        'Security' => 3,
        'Hardware' => 2,
        'Software' => 1,
    ];

    public const CONTRACT_TIER_MAP = [
        'Gold'   => 3,
        'Silver' => 2,
        'Bronze' => 1,
    ];

    /**
     * Compute deterministic priority_score (9..27) and priority ('P1'|'P2'|'P3').
     *
     * @return array{
     *     impact: int,
     *     urgency: int,
     *     asset_weight: int,
     *     tier_weight: int,
     *     priority_score: int,
     *     priority: string
     * }
     */
    public function calculate(
        int $impact,
        int $urgency,
        Asset|string $asset,
        Company|string $company,
    ): array {
        $clampedImpact = max(1, min(3, $impact));
        $clampedUrgency = max(1, min(3, $urgency));

        $assetCategory = $asset instanceof Asset ? (string) $asset->category : $asset;
        $contractTier = $company instanceof Company ? (string) $company->contract_tier : $company;

        $assetWeight = $this->assetWeight($assetCategory);
        $tierWeight = $this->tierWeight($contractTier);

        $score = ($clampedImpact * self::IMPACT_WEIGHT)
            + ($clampedUrgency * self::URGENCY_WEIGHT)
            + ($assetWeight * self::ASSET_WEIGHT)
            + ($tierWeight * self::TIER_WEIGHT);

        return [
            'impact'         => $clampedImpact,
            'urgency'        => $clampedUrgency,
            'asset_weight'   => $assetWeight,
            'tier_weight'    => $tierWeight,
            'priority_score' => $score,
            'priority'       => $this->priorityForScore($score),
        ];
    }

    public function assetWeight(string $category): int
    {
        return self::ASSET_CRITICALITY_MAP[$category] ?? 1;
    }

    public function tierWeight(string $tier): int
    {
        return self::CONTRACT_TIER_MAP[$tier] ?? 1;
    }

    public function priorityForScore(int $score): string
    {
        if ($score >= 21) {
            return 'P1';
        }

        if ($score >= 15) {
            return 'P2';
        }

        return 'P3';
    }
}
