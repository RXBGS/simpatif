<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder; // ✅ Tambahkan namespace yang benar
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil UserSeeder
        // $this->call(UserSeeder::class);
        $this->call(TimeslotSeeder::class);

        // $this->call(JamPerkuliahanSeeder::class);
    }
}
