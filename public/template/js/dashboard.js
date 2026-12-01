document.addEventListener('DOMContentLoaded', function () {
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Angka statistik naik pelan-pelan
    document.querySelectorAll('[data-dash-count]').forEach(function (el) {
        var target = Number(el.dataset.dashCount);
        if (reduceMotion || isNaN(target)) return;

        var durasi = 900, mulai = null;
        function langkah(waktu) {
            if (mulai === null) mulai = waktu;
            var p = Math.min((waktu - mulai) / durasi, 1);
            var nilai = Math.round(target * (1 - Math.pow(1 - p, 3)));
            el.textContent = nilai.toLocaleString('id-ID');
            if (p < 1) requestAnimationFrame(langkah);
        }
        requestAnimationFrame(langkah);
    });

    // 2. Batang grafik dan bar stok terisi dari 0
    setTimeout(function () {
        document.querySelectorAll('.bar[data-h]').forEach(function (el, i) {
            el.style.transitionDelay = (i * 40) + 'ms';
            el.style.height = el.dataset.h + '%';
        });
        document.querySelectorAll('.dash-bar span[data-width]').forEach(function (el) {
            el.style.width = el.dataset.width + '%';
        });
    }, 150);

    // 3. Cari di tabel penjualan terbaru
    var input = document.getElementById('dash-cari');
    var tabel = document.getElementById('dash-tabel');
    var kosong = document.getElementById('dash-kosong');
    if (!input || !tabel) return;

    var baris = tabel.querySelectorAll('tbody tr');
    input.addEventListener('input', function () {
        var kata = input.value.trim().toLowerCase();
        var tampil = 0;
        baris.forEach(function (tr) {
            var cocok = tr.textContent.toLowerCase().indexOf(kata) !== -1;
            tr.hidden = !cocok;
            if (cocok) tampil++;
        });
        kosong.hidden = tampil !== 0;
    });
});