<?php

namespace Database\Seeders;

use App\Models\User;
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
            'name' => 'Admin Sierra',
            'email' => 'admin@sierra.com',
            'password' => bcrypt('password')
        ]);
        
        $this->call(AssetGalonSeeder::class);
        $this->call(KemasanMasukSeeder::class);
        $this->call(KemasanKeluarSeeder::class);
        $this->call(GalonMasukSeeder::class);
        $this->call(GalonKeluarSeeder::class);
    }
}
