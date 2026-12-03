# Viltje Implementation Plan

**Goal:** A turn based card game that group members play when they are physically together.

**Architecture:** Plain Eloquent models, one action per move, a Livewire screen that polls. Start and join go through controllers with a Form Request that checks GPS.

**Tech Stack:** Laravel 13, Livewire 4, Flux, Pest.

**Spec:** docs/superpowers/specs/2026-12-03-viltje-card-game-design.md

## Global Constraints

- Join within 300 m of the host; accuracy worse than 300 m is refused.
- 2 to 6 players, 7 cards each.
- No json or enum columns, no `DB::` facade, explicit named routes, every text in `lang/nl.json`.

## Builder's calls

- Status is derived from `started_at` and `finished_at`.
- Drawing ends your turn. +2 and +4 make the next player draw and skip. Reverse with 2 players skips. The first card is a number.
- One open table per group. Unfinished tables are deleted after 3 hours (`close-stale-games`).
- The host position is cleared as soon as the game starts, since nobody can join after that.
- The host can stop a game at any time.

## Review Focus

- Move sent out of turn, with someone else's card, or twice (double tap): refused, nothing changes.
- Pile and discard both exhausted: drawing gives what is there, the game goes on.
- Member removed from the group during a game: loses access.
- Opponents' cards never reach the browser.
- GPS denied or unavailable: a readable message, no submit.

## Tasks (one commit each)

1. #22 data: migration, `CardType`, `Game`, `GamePlayer`, `GameCard`, `CardTypeSeeder`, factory. Test `tests/Feature/Games/GameDataTest.php`.
2. #23 rules: `App\Actions\Games\{StartGame,PlayCard,DrawCard,CallLast,CallOut}Action`, `App\Games\GameRuleViolation`, `close-stale-games`. Test `GameRulesTest.php`.
3. #24 proximity: `GameLocationRequest`, `Game::isWithinReach(Coordinates)`, `resources/js/games/`.
4. #25 tables: `GamesController` (store, show, destroy), `JoinGameController`, `StartGameController`, `GamePolicy`, group page. Test `GameTablesTest.php` (covers #24 too).
5. #26 screen: `games/⚡table.blade.php`. Test `GameScreenTest.php`.
6. #27 demo: `DemoGameSeeder`, README.
