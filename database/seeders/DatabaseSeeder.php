<?php

namespace Database\Seeders;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        User::factory()->admin()->create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@saudade.test',
        ]);

        $lisa = User::factory()->create([
            'name' => 'Lisa Peeters',
            'username' => 'lisa',
            'email' => 'lisa@saudade.test',
        ]);

        $this->seedFollows($lisa);

        User::factory()->venue()->create([
            'name' => 'Café De Muze',
            'email' => 'demuze@saudade.test',
        ]);
    }

    protected function seedFollows(User $lisa): void
    {
        foreach (['Tom Janssens', 'Sara El Amrani', 'Jonas Maes', 'Amira Willems'] as $name) {
            $friend = $this->createPerson($name);

            Follow::factory()->between($lisa, $friend)->accepted()->create();
            Follow::factory()->between($friend, $lisa)->accepted()->create();
        }

        Follow::factory()->between($this->createPerson('Noah Claes'), $lisa)->create();

        $this->createPerson('Elif Demir', isPrivate: false);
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
