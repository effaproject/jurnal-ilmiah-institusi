# AGENTS.md

Aturan untuk agen koding pada proyek **Portal Jurnal Ilmiah Institusi**. Acuan fitur: `docs/PRD.md`. Acuan tampilan: folder `design/`.

## Cara Kerja
- Baca `docs/PRD.md` sebelum mengubah kode. Jangan menambah fitur di luar PRD tanpa bertanya.
- Kerjakan satu fitur per langkah, lalu jalankan test.
- Jelaskan singkat berkas yang diubah dan alasannya (mahasiswa harus bisa menjelaskan kode saat demo).
- Gunakan bahasa Indonesia untuk teks antarmuka, bahasa Inggris untuk nama kode.

## Stack
- Laravel 13 (PHP 8.3+), Blade, Tailwind CSS, Alpine.js, Vite.
- Database: MySQL (lokal), PostgreSQL Supabase (produksi).
- Jangan menambah React, Vue, Livewire, Filament, atau paket admin lain.

## Struktur Folder
```
app/Http/Controllers/          controller publik
app/Http/Controllers/Admin/    controller panel admin
app/Http/Controllers/Auth/     login dan logout
app/Http/Middleware/           pemeriksaan role
app/Http/Requests/             validasi form
app/Models/
database/migrations|factories|seeders/
resources/views/layouts/       public.blade.php, admin.blade.php
resources/views/components/    komponen yang dipakai ulang
resources/views/public/
resources/views/admin/
routes/web.php
tests/Feature/
docs/                          PRD, prompt, screenshots/
design/                        ekspor Google Stitch
```

## Konvensi Penamaan
| Jenis | Aturan | Contoh |
|---|---|---|
| Model | PascalCase, tunggal | `Journal`, `Issue` |
| Tabel | snake_case, jamak | `journals`, `issues` |
| Controller | PascalCase + Controller | `Admin\IssueController` |
| Form Request | Aksi + Model + Request | `StoreIssueRequest` |
| Route name | titik | `admin.issues.edit` |
| View | kebab-case | `public/journals/show.blade.php` |
| Variabel dan method | camelCase | `latestIssues` |
| Test | akhiran Test | `IssueCrudTest` |

## Aturan Kode
- Gunakan resource controller, Eloquent, dan eager loading (`with`) untuk mencegah N+1.
- Validasi wajib di Form Request. Model wajib memakai `$fillable`.
- Role: `admin` dan `editor`. Editor **wajib 403** di manajemen pengguna dan pengaturan situs, diperiksa di route/middleware, bukan hanya menyembunyikan menu.
- Migration harus aman untuk MySQL dan PostgreSQL: tanpa ENUM native, tanpa SQL mentah khusus satu database.
- Pencarian memakai `whereLike` agar tidak peka huruf besar/kecil di kedua database.
- Unggahan lewat `Storage::disk(config('filesystems.default'))`, jangan menulis langsung ke `public/`.
- Tampilan mobile-first, rapi di 360 px dan 1366 px. Tabel admin dibungkus `overflow-x-auto`.
- Gunakan `{{ }}` untuk menampilkan data; hindari `{!! !!}`. Semua form memakai `@csrf`.

## Menjalankan Proyek
```bash
composer install
npm install
cp .env.example .env        # Windows CMD: copy .env.example .env
php artisan key:generate
# buat database MySQL, lalu isi DB_* di .env
php artisan migrate --seed
php artisan storage:link
npm run dev                 # terminal 1
php artisan serve           # terminal 2
```
Build produksi: `npm run build`

## Test
Jalankan `php artisan test` setelah setiap perubahan. Minimal mencakup:
1. Editor mendapat 403 di manajemen pengguna.
2. Editor mendapat 403 di pengaturan situs.
3. CRUD jurnal.
4. CRUD edisi.
5. Validasi menolak edisi ganda atau data kosong.
6. Halaman publik bisa dibuka dan edisi draf menghasilkan 404.

Pastikan `phpunit.xml` memakai database test terpisah. Jangan menghapus atau melemahkan test agar lulus.

## Produksi (Vercel + Supabase)
- Runtime `vercel-php` diatur di `vercel.json`.
- Filesystem Vercel tidak permanen: gambar disimpan di Supabase Storage (S3-compatible), session dan cache tidak memakai file, log ke `stderr`.
- Gunakan koneksi pooler Supabase dan nonaktifkan Data API.
- `APP_DEBUG=false`. Rahasia diisi di Environment Variables Vercel.
- Jangan menjalankan `migrate:fresh` pada database produksi.

## Larangan Keamanan
- **Jangan commit** `.env`, API key (termasuk Google Stitch), password database, atau kunci S3.
- `.env` wajib ada di `.gitignore`. `.env.example` hanya berisi nama variabel atau nilai contoh.
- Konfigurasi MCP yang berisi API key tidak boleh masuk repositori.
- Periksa `git status` sebelum commit. Jika rahasia terlanjur ter-push, segera ganti kuncinya.
- Akun seeder hanya untuk lokal; ganti password di produksi.
