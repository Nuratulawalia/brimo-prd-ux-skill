// Perilaku mengikuti INTERACTION-SPEC.md
(function () {
  // Lapisan memproses (minimal 800 ms) dan pencegahan kirim ganda
  document.querySelectorAll('form[data-proses]').forEach(function (f) {
    f.addEventListener('submit', function (ev) {
      ev.preventDefault();
      var tombol = f.querySelector('button[type=submit]');
      if (tombol) tombol.disabled = true;
      var lapisan = document.getElementById('load');
      if (lapisan) lapisan.hidden = false;
      setTimeout(function () { f.submit(); }, 800);
    });
  });

  // Fokus ke judul saat halaman memuat judul utama
  var judul = document.getElementById('judul');
  if (judul) judul.focus({ preventScroll: true });

  // Pembaruan status layanan otomatis setiap 30 detik
  if (document.body.dataset.poll) {
    setInterval(function () {
      fetch('index.php?page=status').then(function (r) { return r.json(); }).then(function (data) {
        data.forEach(function (l) {
          document.querySelectorAll('[data-badge="' + l.layanan + '"]').forEach(function (b) {
            var t = l.status === 'terganggu';
            b.textContent = t ? 'Terganggu' : 'Normal';
            b.className = 'badge ' + (t ? 'b-bad' : 'b-ok');
          });
          document.querySelectorAll('[data-eta="' + l.layanan + '"]').forEach(function (s) {
            if (l.perkiraan_pulih_menit != null) s.textContent = l.perkiraan_pulih_menit;
          });
        });
      }).catch(function () { /* diam: tampilan terakhir tetap dipakai */ });
    }, 30000);
  }
})();
