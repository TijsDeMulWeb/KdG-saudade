<?php

namespace App\Models;

use App\Enums\CardColour;
use App\Enums\CardKind;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $key
 * @property CardKind $kind
 * @property CardColour|null $colour
 * @property int|null $number
 * @property int $copies
 */
#[Fillable(['key', 'kind', 'colour', 'number', 'copies'])]
#[WithoutTimestamps]
class CardType extends Model
{
    public function symbol(): string
    {
        return match ($this->kind) {
            CardKind::Number => (string) $this->number,
            CardKind::Skip => '⊘',
            CardKind::Reverse => '⇄',
            CardKind::DrawTwo => '+2',
            CardKind::Round => '●',
            CardKind::Wild => '★',
            CardKind::WildDrawFour => '+4',
        };
    }

    public function label(): string
    {
        $name = $this->kind === CardKind::Number ? (string) $this->number : $this->kind->label();

        return $this->colour ? "{$this->colour->label()} {$name}" : $name;
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'kind' => CardKind::class,
            'colour' => CardColour::class,
            'number' => 'integer',
            'copies' => 'integer',
        ];
    }
}
