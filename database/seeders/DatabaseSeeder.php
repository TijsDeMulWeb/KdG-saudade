<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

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

        User::factory()->create([
            'name' => 'Lisa Peeters',
            'username' => 'lisa',
            'email' => 'lisa@saudade.test',
        ]);

        User::factory()->venue()->create([
            'name' => 'Café De Muze',
            'email' => 'demuze@saudade.test',
        ]);
    }
}
