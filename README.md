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

### Viltje (card game)

The seed leaves Tom waiting at a table in the group Kot Antwerpen, at Café Het Vierde Glas (51.2205, 4.4024). The table stays open for three hours; seed only that part again with `php artisan db:seed --class=DemoGameSeeder`.

1. Log in as Lisa in one browser and as Tom in another (or a private window).
2. Not near the café? Set the location to the coordinates above in the developer tools (Chrome: Sensors, Safari: Develop, Override location).
3. Lisa joins from the group page, Tom deals.

Players have to be within 300 m of whoever opened the table. The position comes from the browser, so it can be faked: fine for a game, not proof of anything.

Mail is written to `storage/logs/laravel.log`.

Linked calendars are synced every 15 minutes by the scheduler. Locally, run `php artisan schedule:work`, or `php artisan sync-calendar-feeds` to sync once.
