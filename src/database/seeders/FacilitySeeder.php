<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'Laboratorium Komputasi dan Kecerdasan Buatan',
                'description' => 'Dilengkapi komputer kerja performa tinggi dan server lokal untuk mendukung riset perangkat lunak, analisis data, dan eksperimen pembelajaran mesin.',
                'image_path' => null,
            ],
            [
                'name' => 'Perpustakaan Digital dan Ruang Baca',
                'description' => 'Menyediakan akses koleksi buku referensi, repositori tugas akhir, arsip jurnal ilmiah institusi, serta ruang baca yang nyaman bagi sivitas akademika.',
                'image_path' => null,
            ],
            [
                'name' => 'Auditorium Ilmiah dan Ruang Seminar',
                'description' => 'Ruang pertemuan berkapasitas 250 peserta yang digunakan untuk seminar nasional, diseminasi hasil penelitian, dan workshop penulisan ilmiah.',
                'image_path' => null,
            ],
            [
                'name' => 'Pusat Publikasi dan Layanan ISSN',
                'description' => 'Unit layanan pendampingan pengelola jurnal untuk penyiapan metadata terbitan berkala, administrasi ISSN/e-ISSN, serta arsip digital terpusat.',
                'image_path' => null,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(
                ['name' => $facility['name']],
                $facility,
            );
        }
    }
}
