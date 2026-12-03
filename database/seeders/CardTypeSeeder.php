<?php

namespace Database\Seeders;

use App\Enums\CardColour;
use App\Enums\CardKind;
use App\Models\CardType;
use Illuminate\Database\Seeder;

class CardTypeSeeder extends Seeder
{
    public function run(): void
    {
        foreach (CardColour::cases() as $colour) {
            foreach (range(0, 9) as $number) {
                $this->card(CardKind::Number, $colour, $number, $number === 0 ? 1 : 2);
            }

            $this->card(CardKind::Skip, $colour, copies: 2);
            $this->card(CardKind::Reverse, $colour, copies: 2);
            $this->card(CardKind::DrawTwo, $colour, copies: 2);
            $this->card(CardKind::Round, $colour, copies: 1);
        }

        $this->card(CardKind::Wild, copies: 4);
        $this->card(CardKind::WildDrawFour, copies: 4);
    }

    protected function card(CardKind $kind, ?CardColour $colour = null, ?int $number = null, int $copies = 1): void
    {
        $key = implode('-', array_filter([$colour?->value, $kind->value, $number], fn (mixed $part) => $part !== null));

        CardType::updateOrCreate(['key' => $key], [
            'kind' => $kind,
            'colour' => $colour,
            'number' => $number,
            'copies' => $copies,
        ]);
    }
}
