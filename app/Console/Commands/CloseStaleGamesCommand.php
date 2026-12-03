<?php

namespace App\Console\Commands;

use App\Models\Game;
use Illuminate\Console\Command;

class CloseStaleGamesCommand extends Command
{
    protected $signature = 'close-stale-games';

    protected $description = 'Delete card games nobody finished, including the position of the host';

    public function handle(): int
    {
        $deleted = 0;

        foreach (Game::stale()->lazyById() as $game) {
            $this->comment("Deleting game `{$game->id}`");
            $game->delete();
            $deleted++;
        }

        $this->info("All done! {$deleted} deleted.");

        return self::SUCCESS;
    }
}
