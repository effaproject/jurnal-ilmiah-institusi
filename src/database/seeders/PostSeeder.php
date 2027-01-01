<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = [
            // Berita (3 terbit + 1 draf)
            [
                'type' => 'news',
                'title' => 'Jurnal Teknologi Informasi Meraih Peringkat Akreditasi SINTA 3',
                'slug' => 'jurnal-teknologi-informasi-meraih-akreditasi-sinta-3',
                'body' => "Unit Publikasi Ilmiah mengumumkan bahwa Jurnal Teknologi Informasi dan Rekayasa resmi meraih peningkatan akreditasi nasional SINTA 3.\n\nPencapaian ini merupakan hasil kolaborasi tim penyunting, mitra bestari, serta para peneliti yang konsisten menjaga kualitas artikel dan ketepatan jadwal terbit.",
                'image_path' => null,
                'published_at' => now()->subDays(18),
            ],
            [
                'type' => 'news',
                'title' => 'Workshop Tata Kelola Publikasi dan Standar ISSN 2026',
                'slug' => 'workshop-tata-kelola-publikasi-dan-standar-issn-2026',
                'body' => "Lembaga Penelitian dan Pengabdian kepada Masyarakat menyelenggarakan workshop tata kelola jurnal ilmiah bagi pengelola program studi.\n\nMateri meliputi pelaporan ISSN dan e-ISSN, konsistensi metadata volume dan nomor edisi, serta pengarsipan berkas PDF yang mudah diakses pembaca.",
                'image_path' => null,
                'published_at' => now()->subDays(11),
            ],
            [
                'type' => 'news',
                'title' => 'Kolaborasi Riset Energi Terbarukan Lintas Laboratorium',
                'slug' => 'kolaborasi-riset-energi-terbarukan-lintas-laboratorium',
                'body' => "Dosen dan mahasiswa dari tiga program studi meluncurkan riset bersama pemantauan efisiensi energi panel surya di lingkungan kampus.\n\nHasil penelitian tahap awal dijadwalkan untuk dipublikasikan pada edisi berikutnya Jurnal Sains Terapan dan Energi.",
                'image_path' => null,
                'published_at' => now()->subDays(5),
            ],
            [
                'type' => 'news',
                'title' => 'Draf Berita Rencana Peluncuran Repositori Digital',
                'slug' => 'draf-berita-rencana-peluncuran-repositori-digital',
                'body' => 'Artikel ini masih berstatus draf dan belum boleh ditampilkan pada halaman publik.',
                'image_path' => null,
                'published_at' => null,
            ],

            // Pengumuman (3 terbit + 1 draf)
            [
                'type' => 'announcement',
                'title' => 'Jadwal Penerbitan Edisi Semester Ganjil 2026/2027',
                'slug' => 'jadwal-penerbitan-edisi-semester-ganjil-2026-2027',
                'body' => "Pengelola jurnal di lingkungan institusi diharapkan menyelesaikan pemutakhiran metadata edisi terbit paling lambat dua minggu sebelum tanggal publikasi resmi.\n\nPastikan setiap edisi telah dilengkapi judul, volume, nomor, tahun, deskripsi singkat, serta tautan berkas PDF yang valid.",
                'image_path' => null,
                'published_at' => now()->subDays(15),
            ],
            [
                'type' => 'announcement',
                'title' => 'Pembaruan Template Sampul Jurnal dan Edisi',
                'slug' => 'pembaruan-template-sampul-jurnal-dan-edisi',
                'body' => "Mulai tahun terbit 2026, seluruh gambar sampul jurnal dan edisi menggunakan format JPG, PNG, atau WebP dengan ukuran berkas maksimal 2 MB.\n\nRasio potret yang konsisten disarankan agar tampilan kartu katalog tetap rapi di perangkat mobile maupun desktop.",
                'image_path' => null,
                'published_at' => now()->subDays(8),
            ],
            [
                'type' => 'announcement',
                'title' => 'Layanan Konsultasi Pengajuan ISSN dan e-ISSN',
                'slug' => 'layanan-konsultasi-pengajuan-issn-dan-e-issn',
                'body' => "Pusat Publikasi dan Layanan ISSN membuka sesi konsultasi rutin setiap Selasa dan Kamis pukul 09.00–12.00 WITA.\n\nLayanan ini ditujukan bagi pengelola jurnal baru yang ingin memvalidasi kelengkapan data terbitan berkala.",
                'image_path' => null,
                'published_at' => now()->subDays(2),
            ],
            [
                'type' => 'announcement',
                'title' => 'Draf Pengumuman Pemeliharaan Server Akhir Tahun',
                'slug' => 'draf-pengumuman-pemeliharaan-server-akhir-tahun',
                'body' => 'Pengumuman ini masih berupa draf internal dan belum dipublikasikan ke pengunjung.',
                'image_path' => null,
                'published_at' => null,
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(
                ['slug' => $post['slug']],
                $post,
            );
        }
    }
}
