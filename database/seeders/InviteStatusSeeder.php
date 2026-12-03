<?php

namespace Database\Seeders;

use App\Enums\RsvpStatus;
use App\Models\InviteStatus;
use Illuminate\Database\Seeder;

class InviteStatusSeeder extends Seeder
{
    public function run(): void
    {
        foreach (RsvpStatus::cases() as $status) {
            InviteStatus::updateOrCreate(['key' => $status->value], ['name' => ucfirst($status->value)]);
        }
    }
}
