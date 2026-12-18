# UX-SPEC

## Prinsip
1. **Jelaskan, jangan salahkan.** Penyebab gagal ditulis dengan bahasa awam dan menegaskan bukan kesalahan pengguna.
2. **Uang dulu.** Status dana adalah informasi terpenting setelah judul. Tampilkan sebelum tombol apa pun.
3. **Satu aksi utama per layar.** Aksi sekunder tampil lebih ringan.
4. **Tanpa kode teknis.** Jangan tampilkan kode seperti ERR-xxxx atau pesan sistem mentah.
5. **Tahu sebelum mengantre.** Status layanan terlihat di menu sebelum transaksi dimulai.

## Pemetaan kebutuhan ke layar
| Kode | Kebutuhan | Layar | Wujud |
|---|---|---|---|
| UX-01 | Penyebab gagal dalam bahasa awam | Transaksi Gagal | Kartu Penyebab |
| UX-02 | Langkah berikutnya | Transaksi Gagal, Cara Bayar Lain | Tiga pilihan aksi |
| UX-03 | Tahu lebih awal layanan terganggu | Beranda | Lencana status dan banner |
| UX-04 | Perkiraan waktu pulih | Beranda, Transaksi Gagal | Teks perkiraan, diperbarui otomatis |
| UX-05 | Cara bayar lain | Cara Bayar Lain | Daftar metode, QRIS dinonaktifkan |
| UX-06 | Kepastian uang aman | Transaksi Gagal | Kotak status dana berwarna hijau |
| UX-07 | Jalur bantuan | Transaksi Gagal, Bantuan | Tombol Bantuan dan formulir laporan |

## Spesifikasi layar

### 1. Beranda / Menu Transaksi
- Urutan konten: sapaan dan saldo, banner gangguan (hanya jika ada layanan terganggu), tiga menu (QRIS, Transfer, Top Up) dengan lencana status, navigasi bawah.
- Aksi utama: menu QRIS.
- Teks banner: "QRIS sedang gangguan. Perkiraan pulih sekitar {n} menit. Bila mendesak, gunakan cara bayar lain."
- Lencana: "Terganggu" (merah) atau "Normal" (hijau).

### 2. Pindai QRIS dan Konfirmasi
- Urutan: area pindai, kartu ringkasan (Merchant, Nominal, Sumber dana), tombol Bayar, tombol Batal.
- Aksi utama: "Bayar Rp 25.000". Aksi sekunder: "Batal".

### 3. Transaksi Gagal
- Urutan wajib: ikon peringatan dan judul, kartu Penyebab, kotak status dana, kartu perkiraan pulih, tiga tombol.
- Judul: "Transaksi Gagal".
- Penyebab: "Layanan QRIS sedang gangguan. Ini bukan kesalahan Anda."
- Status dana (belum terpotong): "Uang Anda aman. Saldo belum terpotong."
- Status dana (sudah terpotong): "Saldo sudah terpotong. Silakan hubungi Bantuan jika belum kembali."
- Perkiraan pulih: "Sekitar {n} menit" dengan keterangan "Diperbarui otomatis jika berubah".
- Aksi utama: "Pilih Cara Bayar Lain". Sekunder: "Coba Lagi Nanti" (kembali ke Beranda). Tersier: "Bantuan".
- Penyebab lain (teks cadangan): antarbank: "Layanan antarbank sedang gangguan. Ini bukan kesalahan Anda."; data: "Data pembayaran tidak sesuai. Periksa nominal dan merchant, lalu coba lagi."

### 4. Cara Bayar Lain
- Urutan: kalimat pengantar, daftar metode (Transfer ke rekening merchant, Saldo Top Up, QRIS), tombol Lanjut Bayar, tombol Kembali.
- Pengantar: "Pilih cara lain untuk menyelesaikan pembayaran Rp 25.000 ke Toko Berkah Kosan."
- Metode yang tersedia memuat keterangan "Tersedia, layanan normal". QRIS dinonaktifkan dengan keterangan "Sedang terganggu".
- Aksi utama: "Lanjut Bayar".

### 5. Pembayaran Berhasil
- Urutan: ikon dan judul "Pembayaran Berhasil", kartu ringkasan (Penerima, Nominal, Cara bayar, Status), tombol Selesai.

### 6. Bantuan / Laporkan Masalah
- Urutan: kalimat pengantar, pilihan Jenis masalah, kolom Keterangan (opsional), tombol Kirim Laporan, tombol Kembali.
- Pilihan jenis: "Transaksi QRIS gagal", "Saldo terpotong tetapi gagal", "Lainnya".
- Setelah dikirim: "Laporan terkirim. Terima kasih."

## Istilah baku (jangan diganti)
Transaksi Gagal, Cara Bayar Lain, Coba Lagi Nanti, Bantuan, Kirim Laporan, Lanjut Bayar, Selesai.

## Format
Nominal: "Rp 25.000" (titik sebagai pemisah ribuan). Perkiraan waktu: "sekitar 30 menit".
