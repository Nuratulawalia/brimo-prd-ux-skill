# ACCEPTANCE-CRITERIA

Aplikasi dianggap selesai jika semua kriteria di bawah terpenuhi. Format: Given (kondisi), When (aksi), Then (hasil).

## Kriteria per kebutuhan UX
| Kode | Kriteria |
|---|---|
| UX-01 | Given transaksi QRIS gagal, When layar Transaksi Gagal tampil, Then kartu Penyebab memuat kalimat bahasa awam dan tidak memuat kode error |
| UX-02 | Given layar Transaksi Gagal, When dibuka, Then terlihat tiga langkah: Pilih Cara Bayar Lain, Coba Lagi Nanti, Bantuan |
| UX-03 | Given QRIS terganggu, When Beranda dibuka, Then lencana "Terganggu" dan banner tampil sebelum pengguna memulai transaksi |
| UX-04 | Given QRIS terganggu, When Beranda atau layar gagal terbuka, Then perkiraan pulih tampil dan berubah otomatis bila data di database berubah |
| UX-05 | Given layar Cara Bayar Lain, When dibuka, Then metode normal dapat dipilih dan QRIS nonaktif dengan alasan |
| UX-06 | Given transaksi gagal, When layar gagal tampil, Then status dana "Uang Anda aman. Saldo belum terpotong." tampil di atas tombol aksi |
| UX-07 | Given layar Transaksi Gagal, When tombol Bantuan ditekan, Then formulir tampil dan laporan yang dikirim tersimpan di tabel `laporan` |

## Kriteria alur dan data
1. Alur Beranda, Pindai QRIS, Transaksi Gagal, Cara Bayar Lain, Pembayaran Berhasil dapat dijalankan dari awal sampai akhir tanpa error.
2. Minimal 6 layar saling terhubung, tanpa tautan mati.
3. Transaksi gagal dan transaksi berhasil tersimpan di tabel `transaksi`, dengan transaksi berhasil merujuk transaksi asal.
4. Ubah `layanan_status` QRIS menjadi normal: Bayar langsung menghasilkan Pembayaran Berhasil.

## Kriteria tampilan dan kualitas
1. Pada lebar 360 px tidak ada gulir horizontal.
2. Pada 360 x 640, penyebab, status dana, dan tombol Pilih Cara Bayar Lain di layar gagal terlihat tanpa menggulir.
3. Warna, huruf, dan jarak hanya memakai token di `DESIGN-SYSTEM.md`.
4. Istilah tombol dan judul sama persis dengan `UX-SPEC.md`.
5. Kontras teks minimal 4,5 : 1 pada mode terang dan gelap.
6. Semua tombol dapat dijangkau dan dioperasikan dengan keyboard, dengan fokus terlihat.
7. Tidak ada kode error teknis yang tampil kepada pengguna.

## Kriteria keamanan dasar
1. Semua query memakai prepared statement.
2. Semua teks keluaran di-escape.
3. Formulir POST memakai token CSRF.

## Hasil pemeriksaan
Isi tabel ini setelah aplikasi selesai (Lulus / Belum), untuk kedua versi aplikasi. Dipakai pada dokumen perbandingan.
| Kriteria | PRD saja | PRD + UX Skill |
|---|---|---|
| UX-01 sampai UX-07 | [isi] | [isi] |
| Alur dan data | [isi] | [isi] |
| Tampilan dan kualitas | [isi] | [isi] |
| Keamanan dasar | [isi] | [isi] |
