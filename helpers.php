<?php
const MERCHANT = 'Toko Berkah Kosan';
const NOMINAL = 25000;
const SALDO = 250000;

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function rupiah(int $n): string
{
    return 'Rp ' . number_format($n, 0, ',', '.');
}

function pindah(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_t" value="' . e(csrf_token()) . '">';
}

function csrf_periksa(): void
{
    $t = $_POST['_t'] ?? '';
    if (!is_string($t) || !hash_equals($_SESSION['csrf'] ?? '', $t)) {
        http_response_code(400);
        layout_mulai('Sesi tidak valid', 'index.php?page=beranda');
        echo '<p>Sesi tidak valid. Silakan muat ulang halaman dan coba lagi.</p><div class="sp"><a class="btn p" href="index.php?page=beranda">Kembali ke Beranda</a></div>';
        layout_selesai();
        exit;
    }
}

function penyebab_teks(?string $kode): string
{
    return match ($kode) {
        'gangguan_antarbank' => 'Layanan antarbank sedang gangguan. Ini bukan kesalahan Anda.',
        'data_tidak_sesuai' => 'Data pembayaran tidak sesuai. Periksa nominal dan merchant, lalu coba lagi.',
        default => 'Layanan QRIS sedang gangguan. Ini bukan kesalahan Anda.',
    };
}

function tidak_ditemukan(): never
{
    http_response_code(404);
    layout_mulai('Tidak ditemukan', 'index.php?page=beranda');
    echo '<p>Transaksi tidak ditemukan.</p><div class="sp"><a class="btn p" href="index.php?page=beranda">Kembali ke Beranda</a></div>';
    layout_selesai();
    exit;
}
