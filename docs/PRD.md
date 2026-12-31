# PRD: Portal Jurnal Ilmiah Institusi

Proyek UAS Praktik WEB, nomor 26. Modul khusus: **Katalog Jurnal dan Edisi Terbit** (`journals`, `issues`).

## 1. Tujuan
Membangun portal perguruan tinggi yang menampilkan profil institusi serta katalog jurnal ilmiah dan edisi terbitnya, dengan panel admin untuk mengelola konten.

**Pengguna:** pengunjung (tanpa login), editor, dan admin.
**Di luar cakupan:** pengiriman naskah, peer review, pengelolaan artikel per edisi, pendaftaran akun publik, pembayaran.

**Stack:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase dan Vercel (online).

## 2. Fitur Publik
| Halaman | URL | Isi |
|---|---|---|
| Beranda | `/` | Hero, sambutan, 3 jurnal aktif, 3 edisi terbaru, 3 berita, 3 pengumuman, ringkasan program studi dan fasilitas |
| Profil | `/profil` | Sambutan lengkap, visi, misi |
| Informasi | `/informasi` | Daftar berita dan pengumuman, filter jenis, paginasi |
| Detail informasi | `/informasi/{slug}` | Judul, tanggal, gambar, isi |
| Program studi | `/program-studi` | Daftar program studi |
| Fasilitas | `/fasilitas` | Daftar fasilitas dengan foto |
| Katalog jurnal | `/jurnal` | Kartu jurnal, cari nama atau ISSN, paginasi |
| Detail jurnal | `/jurnal/{slug}` | Info jurnal dan daftar edisi, filter tahun |
| Detail edisi | `/edisi/{slug}` | Sampul, volume, nomor, tahun, tanggal terbit, deskripsi, tautan PDF |

Semua halaman memiliki navigasi dan footer. Hanya jurnal aktif dan konten berstatus terbit yang tampil. Edisi dari jurnal nonaktif juga disembunyikan.

## 3. Fitur Admin (`/admin`)
- Login dan logout.
- Dashboard: jumlah jurnal, edisi, berita, dan pengumuman.
- **CRUD jurnal** dan **CRUD edisi** (unggah sampul, status terbit).
- CRUD berita/pengumuman, program studi, dan fasilitas.
- Pengaturan situs: nama situs, hero, sambutan, visi, misi, kontak footer (khusus admin).
- Manajemen pengguna (khusus admin).
- Daftar data memakai paginasi 10 baris. Hapus data selalu meminta konfirmasi.

## 4. Hak Akses
| Fitur | Pengunjung | Editor | Admin |
|---|:-:|:-:|:-:|
| Halaman publik | Ya | Ya | Ya |
| Dashboard | Tidak | Ya | Ya |
| CRUD jurnal dan edisi | Tidak | Ya | Ya |
| CRUD informasi, program studi, fasilitas | Tidak | Ya | Ya |
| Pengaturan situs | Tidak | 403 | Ya |
| Manajemen pengguna | Tidak | 403 | Ya |

Pengunjung yang membuka `/admin` diarahkan ke halaman login. Tidak ada registrasi publik.

## 5. Struktur Data
Semua tabel memiliki `id` (bigint, PK), `created_at`, dan `updated_at` (timestamp). Tidak memakai ENUM native; pilihan disimpan sebagai string dan divalidasi di aplikasi.

**users**
| Kolom | Tipe | Keterangan |
|---|---|---|
| name | string(100) | wajib |
| email | string(150) | unik |
| password | string | di-hash |
| role | string(20) | `admin` / `editor` |

**journals** (modul khusus)
| Kolom | Tipe | Keterangan |
|---|---|---|
| name | string(200) | wajib |
| slug | string(220) | unik |
| issn | string(9), nullable | ISSN cetak |
| e_issn | string(9), nullable | ISSN elektronik |
| description | text | wajib |
| editor_in_chief | string(150) | ketua penyunting |
| frequency | string(100) | contoh: 2 kali setahun |
| cover_path | string, nullable | gambar sampul |
| website_url | string, nullable | situs jurnal |
| is_active | boolean | default true |

**issues** (modul khusus)
| Kolom | Tipe | Keterangan |
|---|---|---|
| journal_id | FK journals | tidak bisa hapus jurnal yang masih punya edisi |
| title | string(200) | judul atau tema edisi |
| slug | string(220) | unik |
| volume | unsigned integer | wajib |
| number | unsigned integer | wajib |
| year | unsigned smallint | wajib |
| published_date | date, nullable | tanggal terbit |
| description | text, nullable | |
| cover_path | string, nullable | gambar sampul |
| pdf_url | string, nullable | tautan berkas |
| is_published | boolean | default false |

Kombinasi `journal_id`, `volume`, `number` harus unik. Relasi: satu jurnal memiliki banyak edisi.

**posts** (berita dan pengumuman)
| Kolom | Tipe |
|---|---|
| type | string(20): `news` / `announcement` |
| title | string(200) |
| slug | string(220), unik |
| body | text |
| image_path | string, nullable |
| published_at | timestamp, nullable (kosong = draf) |

**study_programs:** name string(150), slug string(170) unik, level string(10), description text.

**facilities:** name string(150), description text, image_path string nullable.

**site_settings:** key string(100) unik, value text nullable.

## 6. Validasi Form (sisi server)
| Form | Aturan |
|---|---|
| Login | email wajib dan valid; password wajib; maksimal 5 percobaan per menit |
| Jurnal | name wajib maks. 200; description wajib; issn/e_issn berformat `1234-567X`; website_url URL valid |
| Edisi | journal_id harus ada; volume dan number bilangan bulat minimal 1; year 1900 sampai tahun depan; kombinasi jurnal-volume-nomor unik; published_date wajib jika diterbitkan; pdf_url URL valid |
| Informasi | type `news`/`announcement`; title dan body wajib |
| Program studi | name, level, description wajib |
| Fasilitas | name dan description wajib |
| Pengguna | name wajib; email unik; password minimal 8 dan dikonfirmasi (boleh kosong saat edit); role `admin`/`editor` |
| Gambar | jpg, jpeg, png, webp; maksimal 2 MB |

Slug dibuat otomatis dari judul atau nama; jika sudah dipakai, ditambah angka. Pesan kesalahan berbahasa Indonesia dan isian lama tetap tampil.

## 7. Kriteria Selesai
- [ ] `php artisan migrate:fresh --seed` berjalan tanpa error di MySQL.
- [ ] `php artisan migrate --seed` berjalan tanpa error di PostgreSQL Supabase (Data API nonaktif).
- [ ] Seeder mengisi 1 admin, 1 editor, minimal 3 jurnal, 6 edisi, dan contoh konten lain.
- [ ] Semua halaman publik di bagian 2 bisa dibuka tanpa login.
- [ ] Jurnal dan edisi bisa ditambah, diubah, dihapus, lalu hasilnya terlihat di halaman publik.
- [ ] Edisi draf tidak tampil dan URL-nya menghasilkan 404.
- [ ] Editor mendapat 403 di manajemen pengguna dan pengaturan situs.
- [ ] Form menolak data tidak valid, termasuk edisi ganda.
- [ ] Minimal 5 feature test lulus lewat `php artisan test`.
- [ ] Tidak ada scroll horizontal di lebar 360 px dan 1366 px.
- [ ] Unggahan gambar tetap tampil di versi online (Supabase Storage).
- [ ] Situs tayang di Vercel; `.env` dan API key tidak ada di GitHub.
