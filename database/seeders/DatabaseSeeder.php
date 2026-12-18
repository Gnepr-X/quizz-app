<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $adminRole = Role::create(['name' => 'ADMIN']);
        Role::create(['name' => 'CC']);
        Role::create(['name' => 'RA']);
        Role::create(['name' => 'CAISSIERE']);

        User::create([
            'name' => 'Admin',
            'email' => 'admin@quiz.lean',
            'password' => Hash::make('123456789'),
            'role_id' => $adminRole->id,
        ]);
    }
}
