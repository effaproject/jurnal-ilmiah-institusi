<?php

namespace Database\Seeders;

use App\Models\Issue;
use App\Models\Journal;
use Illuminate\Database\Seeder;

class JournalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $journals = [
            [
                'name' => 'Jurnal Teknologi Informasi dan Rekayasa',
                'slug' => 'jurnal-teknologi-informasi-dan-rekayasa',
                'issn' => '2541-3120',
                'e_issn' => '2541-3139',
                'description' => 'Publikasi ilmiah berkala yang memuat hasil penelitian di bidang rekayasa perangkat lunak, jaringan komputer, keamanan siber, dan kecerdasan buatan terapan.',
                'editor_in_chief' => 'Dr. Hendra Wijaya, M.Kom.',
                'frequency' => '2 kali setahun (Juni & Desember)',
                'cover_path' => null,
                'website_url' => 'https://jurnal.institusi.ac.id/jtir',
                'is_active' => true,
                'issues' => [
                    [
                        'title' => 'Sistem Informasi Terdistribusi dan Keamanan Aplikasi Web',
                        'slug' => 'jtir-vol-5-no-1-2025',
                        'volume' => 5,
                        'number' => 1,
                        'year' => 2025,
                        'published_date' => '2025-06-20',
                        'description' => 'Edisi ini menghimpun penelitian seputar arsitektur layanan mikro, optimasi basis data relasional, serta mitigasi kerentanan aplikasi web.',
                        'pdf_url' => 'https://jurnal.institusi.ac.id/files/jtir-vol5-no1-2025.pdf',
                        'is_published' => true,
                    ],
                    [
                        'title' => 'Kecerdasan Buatan Terapan dan Analitik Data',
                        'slug' => 'jtir-vol-5-no-2-2025',
                        'volume' => 5,
                        'number' => 2,
                        'year' => 2025,
                        'published_date' => '2025-12-18',
                        'description' => 'Membahas pemanfaatan pembelajaran mesin untuk klasifikasi dokumen akademik, deteksi anomali jaringan, dan sistem rekomendasi.',
                        'pdf_url' => 'https://jurnal.institusi.ac.id/files/jtir-vol5-no2-2025.pdf',
                        'is_published' => true,
                    ],
                    [
                        'title' => 'Rekayasa Perangkat Lunak Berkelanjutan',
                        'slug' => 'jtir-vol-6-no-1-2026',
                        'volume' => 6,
                        'number' => 1,
                        'year' => 2026,
                        'published_date' => '2026-06-22',
                        'description' => 'Kumpulan artikel mengenai pengujian otomatis, integrasi berkelanjutan, dan aksesibilitas antarmuka pada portal institusi.',
                        'pdf_url' => 'https://jurnal.institusi.ac.id/files/jtir-vol6-no1-2026.pdf',
                        'is_published' => true,
                    ],
                    [
                        'title' => 'Edisi Khusus Infrastruktur Cloud (Draf)',
                        'slug' => 'jtir-vol-6-no-2-2026',
                        'volume' => 6,
                        'number' => 2,
                        'year' => 2026,
                        'published_date' => null,
                        'description' => 'Draf edisi mendatang yang masih dalam tahap persiapan penyuntingan akhir.',
                        'pdf_url' => null,
                        'is_published' => false,
                    ],
                ],
            ],
            [
                'name' => 'Jurnal Sains Terapan dan Energi',
                'slug' => 'jurnal-sains-terapan-dan-energi',
                'issn' => '2614-882X',
                'e_issn' => '2614-8838',
                'description' => 'Jurnal peer-reviewed yang berfokus pada energi terbarukan, efisiensi termal, instrumentasi industri, dan material terapan.',
                'editor_in_chief' => 'Prof. Dr. Ratna Kusuma, M.T.',
                'frequency' => '2 kali setahun (Mei & November)',
                'cover_path' => null,
                'website_url' => 'https://jurnal.institusi.ac.id/jste',
                'is_active' => true,
                'issues' => [
                    [
                        'title' => 'Inovasi Panel Surya dan Penyimpanan Energi',
                        'slug' => 'jste-vol-4-no-1-2025',
                        'volume' => 4,
                        'number' => 1,
                        'year' => 2025,
                        'published_date' => '2025-05-15',
                        'description' => 'Menyajikan studi eksperimental performa sel surya tropis dan manajemen baterai untuk fasilitas kampus.',
                        'pdf_url' => 'https://jurnal.institusi.ac.id/files/jste-vol4-no1-2025.pdf',
                        'is_published' => true,
                    ],
                    [
                        'title' => 'Otomasi dan Efisiensi Sistem Kelistrikan',
                        'slug' => 'jste-vol-4-no-2-2025',
                        'volume' => 4,
                        'number' => 2,
                        'year' => 2025,
                        'published_date' => '2025-11-20',
                        'description' => 'Fokus pada sensor cerdas, monitoring beban listrik berbasis IoT, dan pengurangan rugi daya di gedung laboratorium.',
                        'pdf_url' => 'https://jurnal.institusi.ac.id/files/jste-vol4-no2-2025.pdf',
                        'is_published' => true,
                    ],
                ],
            ],
            [
                'name' => 'Jurnal Manajemen dan Bisnis Digital',
                'slug' => 'jurnal-manajemen-dan-bisnis-digital',
                'issn' => '2722-4503',
                'e_issn' => '2722-4511',
                'description' => 'Wadah publikasi riset bidang tata kelola organisasi, transformasi digital UMKM, akuntansi terapan, dan kewirausahaan.',
                'editor_in_chief' => 'Dr. Siti Rahmawati, S.E., M.M.',
                'frequency' => '2 kali setahun (April & Oktober)',
                'cover_path' => null,
                'website_url' => 'https://jurnal.institusi.ac.id/jmbd',
                'is_active' => true,
                'issues' => [
                    [
                        'title' => 'Transformasi Digital dan Daya Saing UMKM',
                        'slug' => 'jmbd-vol-3-no-1-2025',
                        'volume' => 3,
                        'number' => 1,
                        'year' => 2025,
                        'published_date' => '2025-04-28',
                        'description' => 'Kajian empiris adopsi pembayaran digital, pemasaran media sosial, dan pencatatan keuangan elektronik pada usaha kecil.',
                        'pdf_url' => 'https://jurnal.institusi.ac.id/files/jmbd-vol3-no1-2025.pdf',
                        'is_published' => true,
                    ],
                    [
                        'title' => 'Tata Kelola Layanan Publik Berbasis Data',
                        'slug' => 'jmbd-vol-3-no-2-2026',
                        'volume' => 3,
                        'number' => 2,
                        'year' => 2026,
                        'published_date' => '2026-10-12',
                        'description' => 'Artikel mengenai akuntabilitas layanan digital, evaluasi kepuasan pengguna, dan literasi data bagi pengambil kebijakan.',
                        'pdf_url' => 'https://jurnal.institusi.ac.id/files/jmbd-vol3-no2-2026.pdf',
                        'is_published' => true,
                    ],
                ],
            ],
            [
                'name' => 'Jurnal Arsip Penelitian Terdahulu',
                'slug' => 'jurnal-arsip-penelitian-terdahulu',
                'issn' => '2088-1140',
                'e_issn' => null,
                'description' => 'Jurnal arsip yang sudah tidak aktif menerbitkan edisi baru. Disimpan sebagai referensi internal dan tidak ditampilkan pada katalog publik.',
                'editor_in_chief' => 'Dr. Bambang Santoso, M.Si.',
                'frequency' => 'Tidak aktif',
                'cover_path' => null,
                'website_url' => null,
                'is_active' => false,
                'issues' => [
                    [
                        'title' => 'Edisi Penutup Arsip Riset Institusi',
                        'slug' => 'japt-vol-1-no-1-2020',
                        'volume' => 1,
                        'number' => 1,
                        'year' => 2020,
                        'published_date' => '2020-12-01',
                        'description' => 'Edisi arsip dari jurnal nonaktif; seharusnya tersembunyi pada halaman publik.',
                        'pdf_url' => 'https://jurnal.institusi.ac.id/files/japt-vol1-no1-2020.pdf',
                        'is_published' => true,
                    ],
                ],
            ],
        ];

        foreach ($journals as $journalData) {
            $issues = $journalData['issues'];
            unset($journalData['issues']);

            $journal = Journal::updateOrCreate(
                ['slug' => $journalData['slug']],
                $journalData,
            );

            foreach ($issues as $issueData) {
                Issue::updateOrCreate(
                    [
                        'journal_id' => $journal->id,
                        'volume' => $issueData['volume'],
                        'number' => $issueData['number'],
                    ],
                    array_merge($issueData, [
                        'journal_id' => $journal->id,
                        'cover_path' => null,
                    ]),
                );
            }
        }
    }
}
