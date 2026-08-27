<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $userRoles = ["customer", "organizer"];
        foreach ($userRoles as $role) {
            UserRole::query()->create([
                "name" => $role,
            ]);
        }
    }
}
