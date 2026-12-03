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
