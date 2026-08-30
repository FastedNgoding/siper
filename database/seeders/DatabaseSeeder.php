<?php

namespace Database\Seeders;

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

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::create([
            'name' => "Udin wali",
            'number_phone' => "6285113175219",
            'password' => Hash::make('password'),
            'role' => 'guardian'
        ]);
        User::create([
            'name' => "Testing Admin",
            'email' => "admin@siper.com",
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);
    }
}
