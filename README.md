# Saudade

Finds a time, a place and a free group of friends. Prototype for the KdG Plug & Play lab.

## Setup

Requires Laravel Herd.

```bash
composer setup
herd link saudade && herd secure saudade
php artisan migrate:fresh --seed
php artisan storage:link
```

Open https://saudade.test.

## Demo

Everything in the seed is made up and relative to the moment you seed, so run `php artisan migrate:fresh --seed` on the day of a demo. It contains a month of history for the venue statistics, a meetup that is running right now and an invite waiting for Lisa.

All passwords are `password`.

| Account | Shows |
|---|---|
| lisa@saudade.test | A person with groups, suggestions, plans and badges |
| tom@saudade.test, sara@saudade.test | Her friends |
| vierdeglas@saudade.test | Venue on Plus, with all statistics |
| boulderloods@saudade.test | Venue on Simple |
| zaalzuid@saudade.test | Venue on the free plan |
| admin@saudade.test | Admin panel at `/admin` |

Mail is written to `storage/logs/laravel.log`.

Linked calendars are synced every 15 minutes by the scheduler. Locally, run `php artisan schedule:work`, or `php artisan sync-calendar-feeds` to sync once.
