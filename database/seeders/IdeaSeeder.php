<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\IdeaCard;
use Illuminate\Database\Seeder;

class IdeaSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'quiz' => ['Quiz', 'question-mark-circle', [
                ['Pub quiz night', 'Eight rounds, one team name you will regret.'],
                ['Music quiz', 'Name that song before your friends do.'],
                ['Film quiz', 'Quotes, posters and one impossible round.'],
            ]],
            'live-music' => ['Live music', 'musical-note', [
                ['Jazz in a small bar', 'Close to the band, closer to each other.'],
                ['Local band night', 'Hear them before everyone else does.'],
                ['Open mic', 'Cheer for strangers, or sign up yourself.'],
            ]],
            'theatre' => ['Theatre', 'ticket', [
                ['Improv comedy', 'The audience decides what happens next.'],
                ['A play in town', 'Two acts and a good talk afterwards.'],
                ['Stand-up night', 'Sit in the front row if you dare.'],
            ]],
            'brunch' => ['Food and drinks', 'cake', [
                ['Long Sunday brunch', 'Pancakes, coffee and no rush.'],
                ['Food market', 'Everyone picks one thing to share.'],
                ['Cocktail workshop', 'Shake it yourself, then taste the result.'],
            ]],
            'sports' => ['Sports', 'trophy', [
                ['Five-a-side football', 'Losers buy the first round.'],
                ['Padel match', 'Two against two, easy to learn.'],
                ['Bowling', 'Gutter balls count as character.'],
            ]],
            'climbing' => ['Climbing', 'arrow-trending-up', [
                ['Bouldering session', 'No ropes, lots of chalk.'],
                ['Climbing intro course', 'Learn to belay and trust a friend.'],
                ['Rooftop climb', 'The view is the reward.'],
            ]],
            'cinema' => ['Cinema', 'film', [
                ['Arthouse film', 'Something you would never pick alone.'],
                ['Blockbuster night', 'Big screen, bigger popcorn.'],
                ['Open air screening', 'Bring a blanket.'],
            ]],
            'exhibitions' => ['Exhibitions', 'photo', [
                ['Museum evening', 'Fewer crowds, longer looks.'],
                ['Photo exhibition', 'Pick your favourite and defend it.'],
                ['Street art walk', 'The gallery is the whole city.'],
            ]],
            'games' => ['Games', 'puzzle-piece', [
                ['Board game cafe', 'Hundreds of games, one sore loser.'],
                ['Escape room', 'Sixty minutes to find out who panics.'],
                ['Retro arcade', 'Defend your childhood high score.'],
            ]],
            'outdoors' => ['Outdoors', 'sun', [
                ['Park picnic', 'The cheapest good afternoon there is.'],
                ['City bike ride', 'Get lost on purpose.'],
                ['Walk along the river', 'Slow pace, long conversations.'],
            ]],
        ];

        foreach ($categories as $key => [$name, $icon]) {
            Category::updateOrCreate(['key' => $key], ['name' => $name, 'icon' => $icon]);
        }

        /** Cards are created one per category at a time, so a deck in id order stays varied. */
        for ($round = 0; $round < 3; $round++) {
            foreach ($categories as $key => [, , $cards]) {
                [$title, $description] = $cards[$round];

                IdeaCard::updateOrCreate(['title' => $title], [
                    'category_id' => Category::where('key', $key)->sole()->id,
                    'description' => $description,
                ]);
            }
        }
    }
}
