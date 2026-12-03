<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Plan;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/** Made-up Antwerp venues with events in the coming two weeks. */
class DemoVenueSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->venues() as $data) {
            $owner = User::where('email', $data['email'])->first()
                ?? User::factory()->venue()->create(['name' => $data['name'], 'email' => $data['email']]);

            $venue = new Venue([
                'name' => $data['name'],
                'description' => $data['description'],
                'address' => $data['address'],
                'latitude' => $data['location'][0],
                'longitude' => $data['location'][1],
            ]);
            $venue->owner()->associate($owner);
            $venue->plan()->associate(Plan::findByKey($data['plan']));
            $venue->save();

            $categories = Category::whereIn('key', $data['categories'])->pluck('id', 'key');
            $venue->categories()->sync($categories->values()->all());

            foreach ($data['events'] as [$title, $category, $day, $hour, $price, $capacity, $offer]) {
                $start = Carbon::today()->addDays($day)->setTime($hour, 0);

                $venue->events()->create([
                    'category_id' => $categories[$category],
                    'title' => $title,
                    'description' => Str::of($title)->append(' at ', $data['name'], '.')->toString(),
                    'starts_at' => $start,
                    'ends_at' => $start->copy()->addHours(3),
                    'price_in_cents' => $price,
                    'capacity' => $capacity,
                    'group_offer' => $offer,
                ]);
            }
        }
    }

    /** @return list<array<string, mixed>> */
    protected function venues(): array
    {
        return [
            [
                'email' => 'vierdeglas@saudade.test',
                'name' => 'Café Het Vierde Glas',
                'description' => 'Brown cafe with live music and a weekly quiz.',
                'address' => 'Saffraanstraat 4, 2000 Antwerpen',
                'location' => [51.2205, 4.4024],
                'plan' => 'venue-plus',
                'categories' => ['quiz', 'live-music'],
                'events' => [
                    ['Thursday pub quiz', 'quiz', 1, 20, 300, 60, '4+ people: free bitterballen'],
                    ['Jazz trio', 'live-music', 4, 20, 0, 80, null],
                    ['Music quiz', 'quiz', 8, 20, 300, 60, '4+ people: first round on us'],
                ],
            ],
            [
                'email' => 'boulderloods@saudade.test',
                'name' => 'Boulderloods Noord',
                'description' => 'Bouldering hall in an old warehouse.',
                'address' => 'Kempischdok 20, 2000 Antwerpen',
                'location' => [51.2358, 4.4132],
                'plan' => 'venue-simple',
                'categories' => ['climbing', 'sports'],
                'events' => [
                    ['Student boulder night', 'climbing', 2, 19, 900, 50, null],
                    ['Beginners session', 'climbing', 5, 14, 1500, 16, null],
                    ['Climbing social', 'climbing', 9, 19, 900, 50, null],
                ],
            ],
            [
                'email' => 'zaalzuid@saudade.test',
                'name' => 'Zaal Zuid',
                'description' => 'Small theatre for improv, stand-up and new makers.',
                'address' => 'Volkstraat 40, 2000 Antwerpen',
                'location' => [51.2096, 4.3945],
                'plan' => 'venue-standard',
                'categories' => ['theatre', 'cinema'],
                'events' => [
                    ['Improv night', 'theatre', 3, 20, 1200, 90, null],
                    ['Short film evening', 'cinema', 6, 19, 700, 70, null],
                    ['Open stage', 'theatre', 11, 20, 0, 90, null],
                ],
            ],
            [
                'email' => 'dobbelsteen@saudade.test',
                'name' => 'De Dobbelsteen',
                'description' => 'Board game cafe with a wall full of boxes.',
                'address' => 'Dambruggestraat 80, 2060 Antwerpen',
                'location' => [51.2232, 4.4259],
                'plan' => 'venue-standard',
                'categories' => ['games', 'quiz', 'brunch'],
                'events' => [
                    ['Game night', 'games', 2, 19, 500, 40, null],
                    ['Sunday brunch and games', 'brunch', 3, 11, 1800, 30, null],
                    ['Quiz for small teams', 'quiz', 10, 20, 400, 40, null],
                    ['Winter game marathon', 'games', 13, 14, 800, 40, null],
                ],
            ],
            [
                'email' => 'ateliervloed@saudade.test',
                'name' => 'Atelier Vloed',
                'description' => 'Exhibitions by young makers, with walks along the river.',
                'address' => 'Sint-Michielskaai 12, 2000 Antwerpen',
                'location' => [51.2150, 4.3922],
                'plan' => 'venue-simple',
                'categories' => ['exhibitions', 'outdoors'],
                'events' => [
                    ['Graduation expo opening', 'exhibitions', 2, 18, 0, 120, null],
                    ['Street art walk', 'outdoors', 10, 14, 600, 20, null],
                    ['Photo night', 'exhibitions', 12, 19, 500, 60, null],
                ],
            ],
            [
                'email' => 'sporthalkade@saudade.test',
                'name' => 'Sporthal De Kade',
                'description' => 'Pitches and padel courts you can book by the hour.',
                'address' => 'Napelsstraat 30, 2000 Antwerpen',
                'location' => [51.2296, 4.4075],
                'plan' => 'venue-standard',
                'categories' => ['sports'],
                'events' => [
                    ['Padel mixer', 'sports', 4, 19, 800, 24, null],
                    ['Five-a-side evening', 'sports', 12, 20, 500, 30, null],
                ],
            ],
        ];
    }
}
