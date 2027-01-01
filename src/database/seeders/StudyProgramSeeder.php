<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programs = [
            [
                'name' => 'Teknik Informatika',
                'slug' => 'd3-teknik-informatika',
                'level' => 'D3',
                'description' => 'Menghasilkan tenaga ahli madya di bidang pengembangan aplikasi web, administrasi basis data, dan pengelolaan infrastruktur jaringan komputer.',
                'image_path' => null,
            ],
            [
                'name' => 'Rekayasa Perangkat Lunak',
                'slug' => 'd4-rekayasa-perangkat-lunak',
                'level' => 'D4',
                'description' => 'Berfokus pada perancangan arsitektur perangkat lunak, pengujian otomatis, keamanan aplikasi, serta pengembangan sistem informasi berskala institusi.',
                'image_path' => null,
            ],
            [
                'name' => 'Sistem Informasi Bisnis',
                'slug' => 'd4-sistem-informasi-bisnis',
                'level' => 'D4',
                'description' => 'Menggabungkan analisis proses bisnis, tata kelola data organisasi, dan pemanfaatan teknologi digital untuk mendukung pengambilan keputusan.',
                'image_path' => null,
            ],
            [
                'name' => 'Teknologi Elektronika',
                'slug' => 'd3-teknologi-elektronika',
                'level' => 'D3',
                'description' => 'Mempelajari sistem kendali, instrumentasi industri, Internet of Things (IoT), dan efisiensi perangkat kelistrikan terapan.',
                'image_path' => null,
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(
                ['slug' => $program['slug']],
                $program,
            );
        }
    }
}
