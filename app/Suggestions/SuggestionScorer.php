<?php

namespace App\Suggestions;

use App\Enums\PlanFeature;
use App\Models\Plan;

/**
 * score = preference x share of the group that is free x distance factor [x visit factor] + plan boost
 *
 * - preference (0 to 1): average over the free members of 0.5 + category score / 6.
 *   Someone who never swiped a category counts as 0.5. Three more likes than dislikes is 1, the reverse 0.
 * - distance factor: 1 / (1 + km / 5), with km the average from the homes of the free members.
 *   So 0 km is 1 and 5 km is 0.5. Without any known home it is 1.
 * - visit factor: 0.8 for dropping by a venue without a planned event.
 * - plan boost: 0.10 for a promoted venue, 0.20 for a strongly promoted one.
 *   Nothing below the minimum preference is suggested, so paying never pushes something the group dislikes.
 */
class SuggestionScorer
{
    public const float NEUTRAL_PREFERENCE = 0.5;

    public const float MINIMUM_PREFERENCE = 0.4;

    public const float VISIT_FACTOR = 0.8;

    protected const float SCORE_RANGE = 6.0;

    protected const float HALVING_DISTANCE_IN_KM = 5.0;

    protected const float PROMOTION_BOOST = 0.10;

    protected const float STRONG_PROMOTION_BOOST = 0.20;

    /** @param  list<int>  $memberScores  One category score per free member. */
    public function preference(array $memberScores): float
    {
        if ($memberScores === []) {
            return self::NEUTRAL_PREFERENCE;
        }

        $preferences = array_map(
            fn (int $score) => max(0.0, min(1.0, self::NEUTRAL_PREFERENCE + $score / self::SCORE_RANGE)),
            $memberScores,
        );

        return array_sum($preferences) / count($preferences);
    }

    public function distanceFactor(?float $kilometers): float
    {
        if ($kilometers === null) {
            return 1.0;
        }

        return 1 / (1 + $kilometers / self::HALVING_DISTANCE_IN_KM);
    }

    public function boost(Plan $venuePlan): float
    {
        if ($venuePlan->hasFeature(PlanFeature::StrongPromotion)) {
            return self::STRONG_PROMOTION_BOOST;
        }

        if ($venuePlan->hasFeature(PlanFeature::Promotion)) {
            return self::PROMOTION_BOOST;
        }

        return 0.0;
    }

    public function score(float $preference, float $freeShare, ?float $kilometers, bool $isVisit, float $boost): float
    {
        $visitFactor = $isVisit ? self::VISIT_FACTOR : 1.0;

        return $preference * $freeShare * $this->distanceFactor($kilometers) * $visitFactor + $boost;
    }
}
