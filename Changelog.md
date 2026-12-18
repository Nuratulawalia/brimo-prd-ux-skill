# Changelog

Semua perubahan penting pada proyek ini dicatat di sini.

## [0.1.1] - 2026-12-18
### Diperbaiki
- Mengganti `mb_strlen` dengan `strlen` pada validasi keterangan laporan, karena ekstensi mbstring tidak tersedia di semua hosting PHP (ditemukan saat pengujian alur).
- Menghilangkan kotak garis fokus pada judul "Transaksi Gagal" yang tampil saat judul menerima fokus otomatis.
### Diubah
- `INTERACTION-SPEC.md`: menambahkan perilaku navigasi bawah (Bantuan aktif, Mutasi nonaktif).

## [0.1.0] - 2026-12-18
### Ditambahkan
- Aplikasi web PHP 8 dengan database SQLite: 6 layar sesuai `README.md`.
- Berkas UX Skill: `AGENTS.md`, `UX-SPEC.md`, `DESIGN-SYSTEM.md`, `INTERACTION-SPEC.md`, `ACCEPTANCE-CRITERIA.md`.
- Sesuai spesifikasi: lencana status dan banner gangguan, kotak status dana, QRIS dinonaktifkan dengan alasan di Cara Bayar Lain, lapisan "Memproses..." dengan pencegahan kirim ganda, pembaruan status layanan otomatis setiap 30 detik, mode terang dan gelap, perlindungan CSRF, dan validasi formulir Bantuan.
- Dokumen `PERBANDINGAN.md` dan gambar pada folder `docs/`.

## Pra-rilis
- PRD awal dan kebutuhan UX-01 sampai UX-07 disusun pada Worksheet 8.
- Prototype klik berbasis HTML dibuat pada Worksheet 12.
