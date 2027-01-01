<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            JournalSeeder::class,
            PostSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            SiteSettingSeeder::class,
        ]);
    }
}
