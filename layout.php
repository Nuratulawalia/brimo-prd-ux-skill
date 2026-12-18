<?php
function layout_mulai(string $judul, ?string $kembali = null, bool $poll = false): void
{
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($judul) . ' | BRImo</title><link rel="stylesheet" href="assets/style.css"></head>';
    echo '<body' . ($poll ? ' data-poll="1"' : '') . '><div class="app" id="app">';
    echo '<header class="bar">';
    if ($kembali) {
        echo '<a class="back" href="' . e($kembali) . '" aria-label="Kembali">&#8592;</a>';
    }
    echo '<span class="bar-title">' . e($judul) . '</span></header>';
    echo '<main class="screen" id="main">';
}

function layout_selesai(): void
{
    echo '</main>';
    echo '<div class="load" id="load" hidden role="status" aria-live="polite"><div class="spin" aria-hidden="true"></div><span>Memproses...</span></div>';
    echo '</div><script src="assets/app.js"></script></body></html>';
}

function lencana(array $layanan): string
{
    $t = $layanan['status'] === 'terganggu';
    return '<span class="badge ' . ($t ? 'b-bad' : 'b-ok') . '" data-badge="' . e($layanan['layanan']) . '">' . ($t ? 'Terganggu' : 'Normal') . '</span>';
}
