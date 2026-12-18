# INTERACTION-SPEC

## Aturan umum
- Setiap layar adalah satu halaman PHP. Tombol Kembali di bilah atas membawa pengguna ke layar sebelumnya sesuai tabel di bawah.
- **Lapisan memproses:** setelah formulir Bayar atau Lanjut Bayar dikirim, tampilkan lapisan "Memproses..." minimal 800 ms sebelum berpindah halaman. Tombol dinonaktifkan selama proses untuk mencegah kirim ganda.
- **Pembaruan otomatis:** layar Beranda dan Transaksi Gagal mengambil `?page=status` setiap 30 detik, lalu memperbarui lencana dan perkiraan waktu tanpa memuat ulang halaman.
- Setelah halaman Transaksi Gagal dimuat, fokus keyboard dan pembaca layar diarahkan ke judul "Transaksi Gagal". Kartu Penyebab memakai `role="alert"`.
- Semua elemen yang bisa ditekan harus bereaksi: perubahan tampilan saat ditekan atau difokuskan.

## Tabel interaksi
| Layar | Elemen | Aksi | Hasil |
|---|---|---|---|
| Beranda | Menu QRIS | Ketuk | Ke Pindai QRIS |
| Beranda | Menu Transfer / Top Up | Ketuk | Ke Cara Bayar Lain (tanpa transaksi asal) |
| Beranda | Navigasi bawah: Bantuan | Ketuk | Ke Bantuan (tanpa transaksi). Tombol Kembali di sana menuju Beranda |
| Beranda | Navigasi bawah: Mutasi | Tidak aktif | Tidak bereaksi, bertanda `aria-disabled` dan berketerangan "Belum tersedia" |
| Pindai QRIS | Bayar | Ketuk | Lapisan memproses lalu: Transaksi Gagal jika QRIS terganggu, Pembayaran Berhasil jika normal |
| Pindai QRIS | Batal | Ketuk | Ke Beranda |
| Transaksi Gagal | Pilih Cara Bayar Lain | Ketuk | Ke Cara Bayar Lain (membawa id transaksi) |
| Transaksi Gagal | Coba Lagi Nanti | Ketuk | Ke Beranda |
| Transaksi Gagal | Bantuan | Ketuk | Ke Bantuan |
| Cara Bayar Lain | Baris metode | Ketuk | Memilih satu metode. Baris nonaktif tidak dapat dipilih dan tidak mendapat fokus |
| Cara Bayar Lain | Lanjut Bayar | Ketuk | Lapisan memproses lalu Pembayaran Berhasil dengan metode terpilih |
| Cara Bayar Lain | Kembali | Ketuk | Ke Transaksi Gagal |
| Pembayaran Berhasil | Selesai | Ketuk | Ke Beranda |
| Bantuan | Kirim Laporan | Ketuk | Simpan laporan, tampilkan "Laporan terkirim. Terima kasih." di tempat, tombol menjadi nonaktif bertulis "Terkirim" |
| Bantuan | Kembali | Ketuk | Ke Transaksi Gagal |

## Keadaan layar
| Keadaan | Perilaku |
|---|---|
| Memuat / memproses | Lapisan memproses dengan spinner |
| Layanan normal | Tidak ada banner, lencana hijau "Normal", Bayar langsung berhasil |
| Layanan terganggu | Banner dan lencana merah "Terganggu" |
| Id transaksi tidak ada | Tampilkan "Transaksi tidak ditemukan." dan tombol "Kembali ke Beranda" |
| Gagal menyimpan | Tampilkan "Terjadi gangguan. Silakan coba lagi." dengan tombol "Coba Lagi" di tempat yang sama |
| Formulir tidak valid | Pesan singkat di bawah kolom, fokus ke kolom bermasalah |

## Keyboard
Urutan Tab mengikuti urutan visual. Enter atau Spasi mengaktifkan tombol. Tombol Esc tidak diperlukan.
