<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'site_name' => 'Portal Jurnal Ilmiah Institusi',
            'hero_title' => 'Etalase Resmi Publikasi dan Edisi Jurnal Ilmiah Institusi',
            'hero_subtitle' => 'Temukan katalog jurnal terakreditasi, arsip edisi terbit lengkap dengan informasi ISSN, serta berita dan pengumuman akademik terbaru.',
            'hero_cta_label' => 'Jelajahi Katalog Jurnal',
            'welcome_title' => 'Sambutan Pimpinan',
            'welcome_message' => "Selamat datang di Portal Jurnal Ilmiah Institusi. Portal ini menjadi pusat informasi resmi untuk mendiseminasikan hasil penelitian dosen, mahasiswa, dan mitra peneliti melalui terbitan berkala yang terkelola secara profesional.\n\nKami berkomitmen menjaga keterbukaan akses arsip ilmiah, ketepatan metadata publikasi, serta kemudahan penelusuran edisi terbit bagi masyarakat akademik dan industri.",
            'vision' => 'Menjadi pusat publikasi dan diseminasi ilmu pengetahuan terapan yang kredibel, terbuka, dan bereputasi di tingkat nasional.',
            'mission' => "1. Mengelola penerbitan jurnal ilmiah institusi secara konsisten dan sesuai standar nasional.\n2. Menyediakan katalog jurnal dan arsip edisi terbit yang mudah ditelusuri oleh publik.\n3. Mendukung peningkatan kualitas riset dan publikasi sivitas akademika lintas program studi.\n4. Membangun tata kelola informasi akademik yang transparan dan berkelanjutan.",
            'footer_address' => 'Jl. Pendidikan No. 26, Kompleks Kampus Terpadu, Banjarmasin',
            'footer_email' => 'publikasi@institusi.ac.id',
            'footer_phone' => '(0511) 3305052',
            'footer_copyright' => '© 2026 Portal Jurnal Ilmiah Institusi. Seluruh hak cipta dilindungi.',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }
    }
}
