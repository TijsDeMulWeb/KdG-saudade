<?php

namespace Database\Seeders;

use App\Models\Follow;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ReferenceDataSeeder::class);

        User::factory()->admin()->create([
            'name' => 'Admin',
            'username' => 'platform-team',
            'email' => 'admin@saudade.test',
        ]);

        $lisa = User::factory()->create([
            'name' => 'Lisa Peeters',
            'username' => 'lisa',
            'email' => 'lisa@saudade.test',
        ]);

        $this->seedFollows($lisa);
        $this->seedGroups($lisa);
        $this->call(DemoAvailabilitySeeder::class);
        $this->call(DemoSwipeSeeder::class);
        $this->call(DemoVenueSeeder::class);
        $this->call(DemoHomeAreaSeeder::class);
        $this->call(DemoActivitySeeder::class);
        $this->call(DemoGameSeeder::class);
    }

    protected function seedFollows(User $lisa): void
    {
        foreach (['Tom Janssens', 'Sara El Amrani', 'Jonas Maes', 'Amira Willems'] as $name) {
            $friend = $this->createPerson($name);

            Follow::factory()->between($lisa, $friend)->accepted()->create();
            Follow::factory()->between($friend, $lisa)->accepted()->create();
        }

        Follow::factory()->between($this->createPerson('Noah Claes'), $lisa)->create();

        $elif = $this->createPerson('Elif Demir', isPrivate: false);
        $mila = $this->createPerson('Mila Peeters');

        foreach (['tom' => [$elif], 'sara' => [$elif, $mila], 'jonas' => [$mila]] as $username => $people) {
            foreach ($people as $person) {
                Follow::factory()->between(User::where('username', $username)->sole(), $person)->accepted()->create();
            }
        }
    }

    protected function seedGroups(User $lisa): void
    {
        $groups = [
            'Kot Antwerpen' => ['tom', 'sara', 'jonas', 'amira'],
            'Climbing crew' => ['sara', 'jonas'],
        ];

        foreach ($groups as $name => $usernames) {
            Group::create(['owner_id' => $lisa->id, 'name' => $name])
                ->syncFriends(User::whereIn('username', $usernames)->pluck('id')->all());
        }
    }

    protected function createPerson(string $name, bool $isPrivate = true): User
    {
        $username = Str::of($name)->before(' ')->lower()->toString();

        return User::factory()->create([
            'name' => $name,
            'username' => $username,
            'email' => "{$username}@saudade.test",
            'is_private' => $isPrivate,
        ]);
    }
}
