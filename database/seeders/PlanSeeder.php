<?php

namespace Database\Seeders;

use App\Enums\PlanFeature;
use App\Models\Plan;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (PlanFeature::cases() as $feature) {
            Permission::findOrCreate($feature->value);
        }

        $plans = [
            'venue-standard' => [Plan::VENUE, 'Standard', 0, []],
            'venue-simple' => [Plan::VENUE, 'Simple', 4495, [
                PlanFeature::Promotion,
                PlanFeature::BasicStats,
            ]],
            'venue-plus' => [Plan::VENUE, 'Plus', 8995, [
                PlanFeature::Promotion,
                PlanFeature::StrongPromotion,
                PlanFeature::BasicStats,
                PlanFeature::ExtendedStats,
                PlanFeature::FeaturedOnMap,
                PlanFeature::GroupOffers,
            ]],
            'user-standard' => [Plan::USER, 'Standard', 0, []],
            'user-premium' => [Plan::USER, 'Premium', 495, [PlanFeature::HidePromotions]],
        ];

        foreach ($plans as $key => [$audience, $name, $price, $features]) {
            Plan::updateOrCreate(['key' => $key], [
                'audience' => $audience,
                'name' => $name,
                'price_in_cents' => $price,
            ])->syncPermissions(array_column($features, 'value'));
        }
    }
}
