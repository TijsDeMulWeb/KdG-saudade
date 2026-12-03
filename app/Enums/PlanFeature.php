<?php

namespace App\Enums;

/** What a paid plan unlocks. The values are permissions granted to plans. */
enum PlanFeature: string
{
    case Promotion = 'be promoted';
    case StrongPromotion = 'be promoted strongly';
    case BasicStats = 'view basic stats';
    case ExtendedStats = 'view extended stats';
    case FeaturedOnMap = 'be featured on the map';
    case GroupOffers = 'offer group deals';
    case HidePromotions = 'hide promotions';

    public function label(): string
    {
        return match ($this) {
            self::Promotion => __('Boosted in suggestions, with a "Promoted" label'),
            self::StrongPromotion => __('Twice the boost in suggestions'),
            self::BasicStats => __('Statistics: shown, invited and accepted'),
            self::ExtendedStats => __('Statistics per day and per age group, with conversion'),
            self::FeaturedOnMap => __('Featured pin on the discovery map'),
            self::GroupOffers => __('Group offers on your events'),
            self::HidePromotions => __('No promoted suggestions or featured pins'),
        };
    }
}
