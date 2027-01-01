<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@portal-jurnal.test'],
            [
                'name' => 'Administrator Portal',
                'password' => 'password',
                'role' => 'admin',
                'email_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
            ['email' => 'editor@portal-jurnal.test'],
            [
                'name' => 'Editor Jurnal',
                'password' => 'password',
                'role' => 'editor',
                'email_verified_at' => now(),
            ],
        );
    }
}
