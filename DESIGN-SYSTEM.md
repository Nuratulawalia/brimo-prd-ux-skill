# DESIGN-SYSTEM

Semua nilai di bawah ini wajib dipakai sebagai variabel CSS (`:root`). Jangan menulis nilai warna atau ukuran lain di luar tabel ini.

## Warna (mode terang dan gelap)
| Token | Terang | Gelap | Pemakaian |
|---|---|---|---|
| `--bg` | #eaf0f8 | #0c1320 | Latar halaman |
| `--phone` | #ffffff | #152036 | Latar kontainer aplikasi |
| `--surface` | #f2f6fb | #1d2b44 | Kartu, kolom input |
| `--text` | #14213d | #e8eef8 | Teks utama |
| `--muted` | #566780 | #a0b1c9 | Teks pendukung |
| `--line` | #d6dfeb | #2a3a56 | Garis dan batas |
| `--brand` | #0a58ca | #5b95ff | Aksi utama, header |
| `--brand-t` | #ffffff | #07132b | Teks di atas warna brand |
| `--ok` / `--okbg` | #0f7a3a / #e2f5e9 | #6fdc9a / #14301f | Sukses, uang aman |
| `--bad` / `--badbg` | #b42318 / #fdeceb | #ff9189 / #3a1a18 | Gangguan |
| `--warn` / `--warnbg` | #85560a / #fff3d1 | #ffd070 / #3a2d0c | Banner peringatan |

Gunakan `@media (prefers-color-scheme: dark)` untuk nilai gelap. Rasio kontras teks minimal 4,5 : 1.

## Tipografi
Huruf: `system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif`.
| Peran | Ukuran / tebal |
|---|---|
| Judul layar (h2) | 20 px / 700 |
| Bilah atas | 16 px / 700 |
| Teks isi | 14-15 px / 400-600 |
| Keterangan | 12 px / 400 |
| Tombol | 15 px / 700 |
| Saldo | 22 px / 700 |

## Jarak dan bentuk
- Skala jarak: 4, 8, 12, 16 px. Padding layar 16 px, jarak antar blok 12 px.
- Radius: tombol 12 px, kartu 14 px, lencana penuh (99 px), kontainer 30 px.
- Lebar kontainer maksimum 370 px, di tengah pada layar lebar.

## Komponen
| Komponen | Spesifikasi |
|---|---|
| Bilah atas | Latar `--brand`, teks `--brand-t`, tinggi minimal 52 px, tombol kembali panah di kiri |
| Kartu | Latar `--surface`, garis 1 px `--line`, radius 14, padding 12 x 14 |
| Tombol utama | Latar `--brand`, teks `--brand-t`, lebar penuh, padding 14, radius 12 |
| Tombol sekunder | Transparan, garis 1,5 px `--brand`, teks `--brand` |
| Tombol teks | Tanpa latar, teks `--muted`, 14 px |
| Lencana status | Pil kecil, 11 px tebal, warna `--ok`/`--bad` dengan latar `--okbg`/`--badbg` |
| Banner peringatan | Latar `--warnbg`, teks `--warn`, radius 12, padding 10 x 12 |
| Kotak status dana | Latar `--okbg`, teks `--ok`, tebal 600, ikon centang di depan |
| Baris pilihan | Kartu dengan radio, garis `--brand` bila dipilih, tampil pudar 55% bila nonaktif |
| Kolom isian | Latar `--surface`, garis `--line`, radius 10, huruf 14 px |
| Lapisan memproses | Menutup kontainer, latar `--phone`, spinner `--brand` 38 px dan teks "Memproses..." |

## Aksesibilitas
- Area sentuh minimal 44 x 44 px.
- Fokus keyboard terlihat: garis 2 px `--brand` dengan jarak 2 px.
- Warna tidak menjadi satu-satunya penanda: status selalu disertai teks (Terganggu / Normal).
- Gambar dan ikon dekoratif diberi `aria-hidden="true"`.
