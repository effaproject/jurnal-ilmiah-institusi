Baca AGENTS.md dan docs/PRD.md. Implementasikan desain di folder design/
ke Laravel (Blade, Tailwind, Alpine.js) di dalam src/.
Tahap ini hanya: layout publik (navbar, footer), Beranda, Katalog Jurnal,
Detail Jurnal, dan Detail Edisi, dengan data asli dari database.
File code.html sangat besar karena gambar base64: jangan baca utuh,
abaikan atau buang isi base64 saat menganalisis, dan jangan salin ke Blade.
Satukan versi desktop dan mobile menjadi satu view responsif,
rapi di 360px dan 1366px tanpa scroll horizontal.
Ganti halaman beranda bawaan Laravel dan perbaiki link Dashboard ke admin.
Hanya tampilkan jurnal aktif dan edisi terbit; edisi draf harus 404.
Buat test halaman publik, jalankan php artisan test.
Jangan ubah folder design/, jangan migrate:fresh, jangan commit. Laporkan lalu berhenti.