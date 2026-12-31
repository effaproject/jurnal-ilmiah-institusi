# Prompt Desain Google Stitch: Portal Jurnal Ilmiah Institusi

Cara pakai: jalankan **Prompt 1** lebih dulu, lalu Prompt 2 sampai 4 satu per satu di proyek yang sama. Simpan screenshot tiap hasil di `docs/screenshots/`.

## Prompt 1: Gaya Dasar dan Beranda (Desktop)
```
Desain website portal jurnal ilmiah perguruan tinggi bernama "Portal Jurnal Ilmiah Kampus". Semua teks berbahasa Indonesia. Gaya akademik, bersih, modern, mudah dibaca.

Warna: primer biru tua #1E3A5F, aksen amber #B45309, latar #F8FAFC, kartu #FFFFFF, teks #0F172A, teks sekunder #475569, garis #E2E8F0.
Tipografi: judul Source Serif 4, isi Inter. H1 40px desktop / 28px mobile, H2 28px / 22px, isi 16px.
Komponen: sudut 8px, bayangan tipis, tombol primer biru tua, kontras teks tinggi.

Buat halaman Beranda desktop lebar 1366px, konten maksimal 1200px:
1. Navbar: logo, Beranda, Profil, Informasi, Program Studi, Fasilitas, Jurnal.
2. Hero: judul, deskripsi singkat, tombol "Jelajahi Jurnal", kotak pencarian jurnal.
3. Sambutan pimpinan dengan foto.
4. Jurnal unggulan: 3 kartu (sampul, nama, ISSN, frekuensi terbit).
5. Edisi terbaru: 3 kartu (sampul, volume, nomor, tahun).
6. Berita dan pengumuman dalam 2 kolom.
7. Program studi dan fasilitas.
8. Footer: alamat, kontak, tautan.
```

## Prompt 2: Halaman Publik Lain (Desktop)
```
Dengan gaya, navbar, dan footer yang sama, buat halaman desktop 1366px:
1. Profil: sambutan lengkap, visi, misi bernomor.
2. Informasi: tab Berita/Pengumuman, daftar kartu, paginasi.
3. Detail informasi: judul, tanggal, gambar, isi.
4. Program Studi: grid kartu nama, jenjang, deskripsi.
5. Fasilitas: grid foto, nama, deskripsi.
6. Katalog Jurnal: kotak cari nama/ISSN, grid kartu jurnal, paginasi.
7. Detail Jurnal: sampul, ISSN, e-ISSN, ketua penyunting, frekuensi, deskripsi, filter tahun, daftar edisi.
8. Detail Edisi: sampul besar, volume, nomor, tahun, tanggal terbit, deskripsi, tombol "Buka PDF".
```

## Prompt 3: Panel Admin (Desktop)
```
Dengan palet yang sama, buat panel admin desktop 1366px, teks Indonesia:
1. Login: email, password, tombol Masuk, contoh pesan error.
2. Dashboard: sidebar (Dashboard, Jurnal, Edisi, Informasi, Program Studi, Fasilitas, Pengaturan, Pengguna) dan 4 kartu jumlah data.
3. Daftar Jurnal: tabel, pencarian, tombol Tambah, Ubah, Hapus, paginasi.
4. Form Jurnal: nama, ISSN, e-ISSN, deskripsi, ketua penyunting, frekuensi, sampul, situs, status aktif.
5. Daftar Edisi: tabel dengan jurnal, volume, nomor, tahun, status.
6. Form Edisi: pilih jurnal, judul, volume, nomor, tahun, tanggal terbit, deskripsi, sampul, tautan PDF, status terbit.
7. Dialog konfirmasi hapus.
8. Daftar dan form untuk Informasi, Program Studi, Fasilitas, Pengguna.
9. Pengaturan situs: nama situs, hero, sambutan, visi, misi, kontak.
```

## Prompt 4: Versi Mobile (360px)
```
Buat versi mobile lebar 360px untuk semua halaman publik dan admin di atas, dengan warna dan tipografi yang sama.
Aturan: navbar dan sidebar menjadi menu hamburger, grid menjadi 1 kolom, form 1 kolom, tombol minimal tinggi 44px, tabel admin menjadi daftar kartu, tidak ada scroll horizontal.
```

Jika Stitch hanya membuat sebagian halaman, kirim lagi: `Lanjutkan halaman yang belum dibuat: [nama halaman], dengan gaya yang sama.`

## Contoh Prompt Revisi
Pilih sesuai masalah yang benar-benar terlihat pada hasil.

**Revisi 1 (hierarki):**
```
Perjelas tombol "Jelajahi Jurnal" dan kotak pencarian di hero. Kurangi tinggi hero agar bagian jurnal cepat terlihat. Samakan ukuran semua kartu jurnal dan edisi.
```

**Revisi 2 (mobile):**
```
Pada lebar 360px, perbaiki elemen yang terpotong, beri padding samping 16px, buat sampul edisi proporsional 3:4, dan pastikan menu hamburger mudah disentuh.
```

## Log Revisi (isi setelah dicoba, minimal 2)
| No | Tanggal | Halaman | Masalah | Prompt revisi | Hasil | Screenshot sebelum / sesudah |
|---|---|---|---|---|---|---|
| 1 | | | | | | |
| 2 | | | | | | |
| 3 | | | | | | |
