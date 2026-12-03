<?php

namespace Database\Seeders;

use App\Models\Friendship;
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

        $this->seedFriends($lisa);

        User::factory()->venue()->create([
            'name' => 'Café De Muze',
            'email' => 'demuze@saudade.test',
        ]);
    }

    protected function seedFriends(User $lisa): void
    {
        foreach (['Tom Janssens', 'Sara El Amrani', 'Jonas Maes', 'Amira Willems'] as $name) {
            Friendship::factory()->accepted()->create([
                'requester_id' => $lisa->id,
                'addressee_id' => $this->createPerson($name)->id,
            ]);
        }

        Friendship::factory()->create([
            'requester_id' => $this->createPerson('Noah Claes')->id,
            'addressee_id' => $lisa->id,
        ]);
    }

    protected function createPerson(string $name): User
    {
        $username = Str::of($name)->before(' ')->lower()->toString();

        return User::factory()->create([
            'name' => $name,
            'username' => $username,
            'email' => "{$username}@saudade.test",
        ]);
    }
}
