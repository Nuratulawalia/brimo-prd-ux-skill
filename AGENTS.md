# AGENTS.md

Panduan untuk agen AI yang membangun atau mengubah proyek ini.

## Konteks
Aplikasi simulasi **penanganan transaksi gagal pada BRImo** (mobile banking). Masalah yang diselesaikan: saat transaksi gagal, pengguna tidak tahu penyebab, status uangnya, dan langkah berikutnya. Persona: Putri, mahasiswa 19-23 tahun, sering terburu-buru di kasir.

## Urutan membaca (wajib sebelum menulis kode)
1. `README.md` (PRD, kebutuhan UX-01 sampai UX-07, stack, rute, tabel data)
2. `UX-SPEC.md` (isi dan teks tiap layar)
3. `DESIGN-SYSTEM.md` (warna, huruf, komponen)
4. `INTERACTION-SPEC.md` (perilaku interaksi dan keadaan layar)
5. `ACCEPTANCE-CRITERIA.md` (syarat selesai)

## Stack dan perintah
- PHP 8 tanpa framework, SQLite lewat PDO, HTML/CSS/JS biasa. Tanpa build.
- Buat database: `php database/init.php`
- Jalankan: `php -S localhost:8000 -t public`

## Aturan wajib
1. Hanya 6 layar sesuai `README.md`. Jangan menambah layar.
2. Teks yang tertulis di `UX-SPEC.md` dipakai persis. Jangan mengarang kata baru untuk tombol atau judul.
3. Jangan pernah menampilkan kode error teknis kepada pengguna.
4. Setiap layar punya satu aksi utama yang paling menonjol.
5. Layar Transaksi Gagal wajib memuat penyebab, status dana, dan langkah berikutnya tanpa menggulir pada layar 360 x 640.
6. Semua nilai warna, ukuran, dan jarak diambil dari `DESIGN-SYSTEM.md`. Jangan menulis nilai baru di CSS.
7. Semua tombol memakai elemen `<button>` atau `<a>` yang benar, dengan area sentuh minimal 44 x 44 px.
8. Keamanan dasar: semua query memakai prepared statement, semua keluaran di-escape, dan form POST memakai token CSRF sederhana.
9. Bahasa antarmuka: Indonesia, sapaan "Anda", tidak menyalahkan pengguna.

## Aturan perubahan
- Setiap perubahan dicatat di `Changelog.md` (versi, tanggal, isi perubahan).
- Sebelum selesai, jalankan pemeriksaan di `ACCEPTANCE-CRITERIA.md` dan laporkan kriteria yang belum terpenuhi.
- Jika sebuah permintaan bertentangan dengan `README.md` atau `UX-SPEC.md`, tanyakan dulu sebelum mengubah.
