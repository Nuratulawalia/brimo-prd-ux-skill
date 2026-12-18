# Perbandingan: PRD saja vs PRD + UX Skill

## Cara kedua versi dibuat
- **Versi A (PRD saja):** dibangun hanya dari `README.md` (PRD). Teks tombol dan istilah mengikuti kata-kata di PRD.
- **Versi B (PRD + UX Skill):** dibangun dari `README.md` ditambah lima berkas: `AGENTS.md`, `UX-SPEC.md`, `DESIGN-SYSTEM.md`, `INTERACTION-SPEC.md`, dan `ACCEPTANCE-CRITERIA.md`.
- Keduanya memakai stack dan skema database yang sama (PHP 8, SQLite), sehingga perbedaan terutama berasal dari berkas UX Skill.
- **Keterbatasan:** kedua versi ditulis oleh asisten AI yang sama dalam satu sesi kerja dan oleh orang yang sama menulis spesifikasinya, jadi perbandingan ini tidak sepenuhnya independen. Hasil kuesioner pengguna (lihat folder Pengujian UX) adalah bukti yang lebih kuat.

## Perbandingan tampilan
Layar Beranda:
![Beranda](docs/perbandingan-beranda.png)

Layar Transaksi Gagal:
![Transaksi Gagal](docs/perbandingan-gagal.png)

Layar Cara Bayar Lain:
![Cara Bayar Lain](docs/perbandingan-cara.png)

Layar Bantuan:
![Bantuan](docs/perbandingan-bantuan.png)

## Perbandingan fitur dan perilaku
| Aspek | A: PRD saja | B: PRD + UX Skill |
|---|---|---|
| Status layanan di Beranda | Teks dalam tanda kurung pada tombol, "QRIS (Terganggu)" | Lencana berwarna dengan teks, ditambah banner gangguan dan perkiraan pulih |
| Penyebab di layar gagal | "Gangguan sistem pada layanan QRIS." | "Layanan QRIS sedang gangguan. Ini bukan kesalahan Anda." |
| Status dana | "Status dana: Belum terpotong" | Kotak hijau "Uang Anda aman. Saldo belum terpotong." di atas tombol |
| Langkah berikutnya | Tiga tombol dengan bobot visual hampir sama | Satu aksi utama menonjol, dua aksi lebih ringan |
| Cara Bayar Lain | Hanya Transfer dan Top Up | Transfer dan Top Up, ditambah QRIS nonaktif dengan alasan "Sedang terganggu" |
| Umpan balik saat memproses | Tidak ada, halaman langsung berpindah | Lapisan "Memproses..." minimal 800 ms dan tombol dikunci agar tidak terkirim ganda |
| Perkiraan pulih | Nilai saat halaman dimuat | Diperbarui otomatis setiap 30 detik dari database |
| Formulir Bantuan | Tombol tetap aktif setelah kirim, tanpa validasi jenis masalah | Pesan "Laporan terkirim", tombol menjadi "Terkirim", ada validasi |
| Halaman tidak ditemukan | Teks polos tanpa tampilan | Tampilan lengkap dengan tombol kembali ke Beranda |
| Mode gelap | Tidak ada | Ada |
| Perlindungan formulir (CSRF) | Tidak ada | Ada |
| Baris kode (PHP, CSS, JS, SQL) | 186 | 453 |

## Pemeriksaan terhadap ACCEPTANCE-CRITERIA.md
Pengukuran otomatis dijalankan dengan browser pada lebar 360 px. Kriteria lain dinilai dari pemeriksaan kode dan uji alur penuh (Beranda sampai Pembayaran Berhasil) pada kedua versi.

| Kriteria | A: PRD saja | B: PRD + UX Skill |
|---|---|---|
| UX-01 Penyebab bahasa awam tanpa kode error | Lulus | Lulus |
| UX-02 Tiga langkah berikutnya terlihat | Lulus | Lulus |
| UX-03 Lencana dan banner sebelum transaksi | Sebagian (teks saja, tanpa banner) | Lulus |
| UX-04 Perkiraan pulih berubah otomatis | Sebagian (tampil, tidak otomatis) | Lulus |
| UX-05 Metode normal dapat dipilih, QRIS nonaktif beralasan | Sebagian (QRIS tidak ditampilkan) | Lulus |
| UX-06 Status dana di atas tombol aksi | Sebagian (ada status, tanpa kalimat penenang) | Lulus |
| UX-07 Laporan tersimpan di tabel `laporan` | Lulus | Lulus |
| Alur penuh dan data tersimpan | Lulus | Lulus |
| Tanpa gulir horizontal di 360 px (terukur) | Lulus | Lulus |
| Penyebab, status dana, dan tombol utama terlihat tanpa gulir di 360 x 640 (terukur) | Lulus | Lulus |
| Tinggi tombol utama minimal 44 px (terukur) | Belum (36 px) | Lulus (48 px) |
| Memakai token desain dan istilah baku | Belum | Lulus |
| Mode terang dan gelap | Belum (hanya terang) | Lulus |
| Prepared statement dan escape keluaran | Lulus | Lulus |
| Token CSRF | Belum | Lulus |

## Kesimpulan sementara
Kedua versi dapat menyelesaikan alur utama dan menyimpan data. Versi B unggul pada kejelasan status layanan, kepastian dana, pembedaan aksi utama, umpan balik saat memproses, dan kerapian kualitas (area sentuh, mode gelap, keamanan formulir). Harga yang dibayar: kode sekitar 2,4 kali lebih banyak dan lebih banyak berkas spesifikasi yang harus dirawat.

Ringkasan hasil kuesioner pengguna:Pada pengujian terhadap 5 responden, versi B (PRD + UX Skill) menyelesaikan 20 dari 20 percobaan tugas (80% tanpa kesulitan), sedangkan versi A (PRD saja) menyelesaikan 17 dari 20 (60% tanpa kesulitan). Rata-rata kejelasan layar gagal 3,8 pada versi B dan 3,4 pada versi A, sedangkan kemudahan keseluruhan sama (4,0). Sebagian besar responden menilai kedua aplikasi sama saja. Selisihnya kecil, jumlah responden terbatas, dan empat dari lima responden mencoba versi A lebih dulu, sehingga hasil ini tidak dianggap pasti. Rincian lengkap ada di Laporan Pengujian UX (folder Pengujian UX)..
