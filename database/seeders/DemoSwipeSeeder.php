<?php

namespace Database\Seeders;

use App\Models\IdeaCard;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Gives the demo group a taste, and leaves Lisa cards to swipe. */
class DemoSwipeSeeder extends Seeder
{
    public function run(): void
    {
        $likes = [
            'lisa' => ['quiz', 'live-music', 'brunch', 'games'],
            'tom' => ['quiz', 'sports', 'games', 'cinema'],
            'sara' => ['quiz', 'climbing', 'live-music', 'outdoors'],
            'jonas' => ['climbing', 'sports', 'quiz', 'outdoors'],
            'amira' => ['brunch', 'theatre', 'exhibitions', 'live-music'],
        ];

        $cards = IdeaCard::with('category')->orderBy('id')->limit(20)->get();

        foreach ($likes as $username => $categories) {
            $user = User::where('username', $username)->sole();

            foreach ($cards as $card) {
                $user->swipes()->create([
                    'idea_card_id' => $card->id,
                    'liked' => in_array($card->category->key, $categories, true),
                ]);
            }
        }
    }
}
