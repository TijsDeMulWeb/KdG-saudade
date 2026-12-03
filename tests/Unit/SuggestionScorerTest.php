<?php

use App\Suggestions\Coordinates;
use App\Suggestions\SuggestionScorer;

beforeEach(function () {
    $this->scorer = new SuggestionScorer;
});

it('turns category scores into a preference between nothing and everything', function (array $scores, float $expected) {
    expect($this->scorer->preference($scores))->toEqualWithDelta($expected, 0.001);
})->with([
    'nobody swiped' => [[0, 0], 0.5],
    'everybody loves it' => [[3, 5], 1.0],
    'everybody hates it' => [[-3, -9], 0.0],
    'mixed' => [[3, -3], 0.5],
]);

it('halves the score at five kilometres', function () {
    expect($this->scorer->distanceFactor(null))->toBe(1.0)
        ->and($this->scorer->distanceFactor(5.0))->toBe(0.5);
});

it('multiplies preference, share and distance, then adds the boost', function () {
    expect($this->scorer->score(1.0, 0.8, 5.0, false, 0.1))->toEqualWithDelta(0.5, 0.001)
        ->and($this->scorer->score(1.0, 1.0, null, true, 0.0))->toEqualWithDelta(0.8, 0.001);
});

it('measures distances', function () {
    $antwerp = new Coordinates(51.2194, 4.4025);
    $brussels = new Coordinates(50.8503, 4.3517);

    expect($antwerp->kilometersTo($brussels))->toEqualWithDelta(41.2, 0.5);
});
