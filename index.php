<?php
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/layout.php';
session_start();

$halaman = $_GET['page'] ?? 'beranda';
$layanan = layanan_semua();
$qris = $layanan['QRIS'];

switch ($halaman) {
    case 'status':
        header('Content-Type: application/json');
        echo json_encode(array_values($layanan));
        break;

    case 'beranda':
        layout_mulai('BRImo', null, true);
        ?>
        <div class="card"><div class="lab">Halo, Putri</div><div class="lab" style="margin-top:6px">Saldo Rekening</div><div class="saldo"><?= e(rupiah(SALDO)) ?></div></div>
        <?php if ($qris['status'] === 'terganggu'): ?>
            <div class="alert" id="banner"><b>QRIS sedang gangguan.</b> Perkiraan pulih sekitar <span data-eta="QRIS"><?= (int) $qris['perkiraan_pulih_menit'] ?></span> menit. Bila mendesak, gunakan cara bayar lain.</div>
        <?php endif; ?>
        <div class="menu">
            <a class="menu-item" href="index.php?page=bayar"><span class="ic" aria-hidden="true">&#9638;</span>QRIS<?= lencana($layanan['QRIS']) ?></a>
            <a class="menu-item" href="index.php?page=cara-lain"><span class="ic" aria-hidden="true">&#8644;</span>Transfer<?= lencana($layanan['Transfer']) ?></a>
            <a class="menu-item" href="index.php?page=cara-lain"><span class="ic" aria-hidden="true">&#43;</span>Top Up<?= lencana($layanan['Top Up']) ?></a>
        </div>
        <nav class="nav" aria-label="Navigasi bawah">
            <span class="a" aria-current="page">Beranda</span>
            <span aria-disabled="true" title="Belum tersedia">Mutasi</span>
            <a href="index.php?page=bantuan">Bantuan</a>
        </nav>
        <?php
        layout_selesai();
        break;

    case 'bayar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_periksa();
            if ($qris['status'] === 'terganggu') {
                $id = transaksi_buat('QRIS', 'gagal', 'gangguan_layanan', 'belum_terpotong', null);
                pindah('index.php?page=gagal&tx=' . $id);
            }
            $id = transaksi_buat('QRIS', 'berhasil', null, 'terpotong', null);
            pindah('index.php?page=berhasil&tx=' . $id);
        }
        layout_mulai('Bayar QRIS', 'index.php?page=beranda');
        ?>
        <div class="qr" aria-hidden="true">&#9638;</div>
        <div class="card">
            <div class="row"><span>Merchant</span><b><?= e(MERCHANT) ?></b></div>
            <div class="row"><span>Nominal</span><b><?= e(rupiah(NOMINAL)) ?></b></div>
            <div class="row"><span>Sumber dana</span><b>Rekening Tabungan</b></div>
        </div>
        <form method="post" action="index.php?page=bayar" data-proses class="sp">
            <?= csrf_field() ?>
            <button class="btn p" type="submit">Bayar <?= e(rupiah(NOMINAL)) ?></button>
            <a class="btn t" href="index.php?page=beranda">Batal</a>
        </form>
        <?php
        layout_selesai();
        break;

    case 'gagal':
        $tx = transaksi_ambil((int) ($_GET['tx'] ?? 0));
        if (!$tx || $tx['status'] !== 'gagal') {
            tidak_ditemukan();
        }
        $l = $layanan[$tx['metode']] ?? $qris;
        layout_mulai('Transaksi Gagal', null, true);
        ?>
        <div class="center"><div class="big" aria-hidden="true">&#9888;&#65039;</div><h1 id="judul" tabindex="-1">Transaksi Gagal</h1></div>
        <div class="card" role="alert"><div class="lab">Penyebab</div><div class="val"><?= e(penyebab_teks($tx['penyebab'] === 'gangguan_layanan' ? null : $tx['penyebab'])) ?></div></div>
        <?php if ($tx['dana_status'] === 'belum_terpotong'): ?>
            <div class="okb"><span aria-hidden="true">&#10003;</span> Uang Anda aman. Saldo belum terpotong.</div>
        <?php else: ?>
            <div class="okb warn">Saldo sudah terpotong. Silakan hubungi Bantuan jika belum kembali.</div>
        <?php endif; ?>
        <?php if ($l['status'] === 'terganggu'): ?>
            <div class="card"><div class="lab">Perkiraan layanan pulih</div><div class="val">Sekitar <span data-eta="<?= e($l['layanan']) ?>"><?= (int) $l['perkiraan_pulih_menit'] ?></span> menit</div><div class="lab">Diperbarui otomatis jika berubah</div></div>
        <?php endif; ?>
        <div class="sp">
            <a class="btn p" href="index.php?page=cara-lain&amp;tx=<?= (int) $tx['id'] ?>">Pilih Cara Bayar Lain</a>
            <a class="btn s" href="index.php?page=beranda">Coba Lagi Nanti</a>
            <a class="btn t" href="index.php?page=bantuan&amp;tx=<?= (int) $tx['id'] ?>">Bantuan</a>
        </div>
        <?php
        layout_selesai();
        break;

    case 'cara-lain':
        $txId = (int) ($_GET['tx'] ?? 0);
        $asal = $txId ? transaksi_ambil($txId) : null;
        $metode = [
            'Transfer' => 'Transfer ke rekening merchant',
            'Top Up' => 'Saldo Top Up',
        ];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_periksa();
            $pilih = $_POST['metode'] ?? '';
            if (!isset($metode[$pilih]) || $layanan[$pilih]['status'] !== 'normal') {
                pindah('index.php?page=cara-lain' . ($asal ? '&tx=' . $asal['id'] : ''));
            }
            $id = transaksi_buat($pilih, 'berhasil', null, 'terpotong', $asal ? (int) $asal['id'] : null);
            pindah('index.php?page=berhasil&tx=' . $id);
        }
        layout_mulai('Cara Bayar Lain', $asal ? 'index.php?page=gagal&tx=' . (int) $asal['id'] : 'index.php?page=beranda');
        $pertama = true;
        ?>
        <p class="lab">Pilih cara lain untuk menyelesaikan pembayaran <?= e(rupiah(NOMINAL)) ?> ke <?= e(MERCHANT) ?>.</p>
        <form method="post" action="index.php?page=cara-lain<?= $asal ? '&amp;tx=' . (int) $asal['id'] : '' ?>" data-proses class="sp-top">
            <?= csrf_field() ?>
            <?php foreach ($metode as $kode => $nama):
                $ok = $layanan[$kode]['status'] === 'normal'; ?>
                <label class="opt<?= $ok ? '' : ' off' ?>">
                    <input type="radio" name="metode" value="<?= e($kode) ?>" <?= $ok ? '' : 'disabled' ?> <?= ($ok && $pertama) ? 'checked' : '' ?>>
                    <span><b><?= e($nama) ?></b><br><span class="lab"><?= $ok ? 'Tersedia, layanan normal' : 'Sedang terganggu' ?></span></span>
                </label>
                <?php if ($ok) { $pertama = false; } ?>
            <?php endforeach; ?>
            <label class="opt off">
                <input type="radio" name="metode_qris" disabled>
                <span><b>QRIS</b><br><span class="lab"><?= $qris['status'] === 'terganggu' ? 'Sedang terganggu' : 'Tersedia, layanan normal' ?></span></span>
            </label>
            <div class="sp">
                <button class="btn p" type="submit">Lanjut Bayar</button>
                <a class="btn t" href="<?= $asal ? 'index.php?page=gagal&amp;tx=' . (int) $asal['id'] : 'index.php?page=beranda' ?>">Kembali</a>
            </div>
        </form>
        <?php
        layout_selesai();
        break;

    case 'berhasil':
        $tx = transaksi_ambil((int) ($_GET['tx'] ?? 0));
        if (!$tx || $tx['status'] !== 'berhasil') {
            tidak_ditemukan();
        }
        $namaMetode = ['Transfer' => 'Transfer', 'Top Up' => 'Saldo Top Up', 'QRIS' => 'QRIS'][$tx['metode']] ?? $tx['metode'];
        layout_mulai('Pembayaran Berhasil');
        ?>
        <div class="center"><div class="big" aria-hidden="true">&#9989;</div><h1 id="judul" tabindex="-1">Pembayaran Berhasil</h1></div>
        <div class="card">
            <div class="row"><span>Penerima</span><b><?= e($tx['merchant']) ?></b></div>
            <div class="row"><span>Nominal</span><b><?= e(rupiah((int) $tx['nominal'])) ?></b></div>
            <div class="row"><span>Cara bayar</span><b><?= e($namaMetode) ?></b></div>
            <div class="row"><span>Status</span><b class="ok-t">Berhasil</b></div>
        </div>
        <div class="sp"><a class="btn p" href="index.php?page=beranda">Selesai</a></div>
        <?php
        layout_selesai();
        break;

    case 'bantuan':
        $txId = (int) ($_GET['tx'] ?? 0);
        $asal = $txId ? transaksi_ambil($txId) : null;
        $kembali = $asal ? 'index.php?page=gagal&tx=' . (int) $asal['id'] : 'index.php?page=beranda';
        $jenisOk = ['Transaksi QRIS gagal', 'Saldo terpotong tetapi gagal', 'Lainnya'];
        $terkirim = false;
        $galat = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_periksa();
            $jenis = $_POST['jenis'] ?? '';
            $ket = trim((string) ($_POST['keterangan'] ?? ''));
            if (!in_array($jenis, $jenisOk, true)) {
                $galat = 'Pilih jenis masalah terlebih dahulu.';
            } elseif (strlen($ket) > 500) {
                $galat = 'Keterangan maksimal 500 karakter.';
            } else {
                $s = db()->prepare('INSERT INTO laporan (transaksi_id, jenis, keterangan) VALUES (?,?,?)');
                $s->execute([$asal ? $asal['id'] : null, $jenis, $ket]);
                $terkirim = true;
            }
        }
        layout_mulai('Bantuan', $kembali);
        ?>
        <p class="lab">Ceritakan masalahnya agar bisa ditindaklanjuti.</p>
        <form method="post" action="index.php?page=bantuan<?= $asal ? '&amp;tx=' . (int) $asal['id'] : '' ?>" class="sp-top">
            <?= csrf_field() ?>
            <div><label class="lab" for="jenis">Jenis masalah</label>
                <select id="jenis" name="jenis" required>
                    <?php foreach ($jenisOk as $j): ?><option<?= (($_POST['jenis'] ?? '') === $j) ? ' selected' : '' ?>><?= e($j) ?></option><?php endforeach; ?>
                </select></div>
            <div><label class="lab" for="ket">Keterangan (opsional)</label>
                <textarea id="ket" name="keterangan" maxlength="500" placeholder="Contoh: gagal saat membayar di kasir"><?= e($terkirim ? '' : ($_POST['keterangan'] ?? '')) ?></textarea></div>
            <?php if ($galat): ?><div class="alert" role="alert"><?= e($galat) ?></div><?php endif; ?>
            <?php if ($terkirim): ?><div class="okb" role="status">&#10003; Laporan terkirim. Terima kasih.</div><?php endif; ?>
            <div class="sp">
                <button class="btn p" type="submit" <?= $terkirim ? 'disabled' : '' ?>><?= $terkirim ? 'Terkirim' : 'Kirim Laporan' ?></button>
                <a class="btn t" href="<?= e($kembali) ?>">Kembali</a>
            </div>
        </form>
        <?php
        layout_selesai();
        break;

    default:
        tidak_ditemukan();
}
