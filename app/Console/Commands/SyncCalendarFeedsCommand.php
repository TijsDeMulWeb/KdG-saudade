<?php

namespace App\Console\Commands;

use App\Actions\Availability\SyncCalendarFeedAction;
use App\Models\User;
use Illuminate\Console\Command;
use Throwable;

class SyncCalendarFeedsCommand extends Command
{
    protected $signature = 'sync-calendar-feeds';

    protected $description = 'Fetch every linked calendar and store when its owner is busy';

    public function handle(SyncCalendarFeedAction $syncCalendarFeed): int
    {
        $this->info('Syncing calendar feeds...');

        $failures = 0;

        foreach (User::withCalendarFeed()->lazyById() as $user) {
            $this->comment("Syncing user `{$user->id}`");

            try {
                $failures += $syncCalendarFeed->execute($user) ? 0 : 1;
            } catch (Throwable $exception) {
                report($exception);
                $failures++;
            }
        }

        $this->info("All done! {$failures} failed.");

        return self::SUCCESS;
    }
}
