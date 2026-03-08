<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\ProductSeeder;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'kenndeclouv',
            'email' => 'kenndeclouv@gmail.com',
            'password' => bcrypt("kenndeclouv"),
        ]);

        $this->call([
            PermissionSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
