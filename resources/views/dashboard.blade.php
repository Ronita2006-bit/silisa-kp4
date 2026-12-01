@extends('layouts.silisa')

@section('title', 'Dashboard · SiLiSa')

@section('content')

<link rel="stylesheet" href="{{ asset('template/css/dashboard.css') }}">

<div class="sl-dash">

  {{-- Banner sambutan --}}
  <section class="sl-hero">
    <div class="sl-hero-text">
      <p class="sl-hello">Hallo, Operator! 👋</p>
      <h1>Selamat datang di SiLiSa</h1>
      <p class="sl-sub">Pantau dan kelola informasi limbah kelapa sawit dengan lebih mudah dan cepat.</p>
      <a href="#" class="sl-btn">Lihat Detail <span>→</span></a>
    </div>
  </section>

  {{-- Kartu ringkasan --}}
  <section class="sl-kpis">
    <article class="sl-kpi">
      <div class="sl-ico green">♻️</div>
      <div><small>Total Limbah</small><strong>12.5 Ton</strong><span class="up">↑ 8%</span></div>
    </article>
    <article class="sl-kpi">
      <div class="sl-ico orange">🔄</div>
      <div><small>Limbah Terjual</small><strong>10.2 Ton</strong><span class="up">↑ 12%</span></div>
    </article>
    <article class="sl-kpi">
      <div class="sl-ico green">🗑️</div>
      <div><small>Sisa Limbah</small><strong>2.3 Ton</strong><span class="down">↓ 5%</span></div>
    </article>
    <article class="sl-kpi">
      <div class="sl-ico orange">📅</div>
      <div><small>Aktivitas Hari Ini</small><strong>28</strong><span class="up">↑ 10%</span></div>
    </article>
  </section>

  <div class="sl-main">
    {{-- Grafik tren --}}
    <section class="sl-card">
      <div class="sl-card-head">
        <h3>📈 Tren Pengelolaan Limbah</h3>
        <div class="sl-tabs" id="slTabs">
          <button class="active" data-r="harian">Harian</button>
          <button data-r="mingguan">Mingguan</button>
          <button data-r="bulanan">Bulanan</button>
        </div>
      </div>
      <div class="sl-chart-wrap">
        <svg id="slChart" viewBox="0 0 640 260"></svg>
        <div id="slTip" class="sl-tip"></div>
      </div>
    </section>

    {{-- Kolom kanan (pakai div, bukan aside, supaya tidak kena gaya sidebar template) --}}
    <div class="sl-side">
      <section class="sl-card">
        <div class="sl-card-head">
          <h3>🔔 Notifikasi</h3><a href="#" class="sl-link">Lihat Semua →</a>
        </div>
        <div class="sl-notif">
          <span class="sl-check">✓</span>
          <div><b>Data limbah hari ini berhasil diperbarui</b><small>2 jam yang lalu</small></div>
        </div>
      </section>

      <section class="sl-card">
        <div class="sl-card-head"><h3>⚡ Aksi Cepat</h3></div>
        <div class="sl-quick">
          <a href="#"><i>📝</i>Input Data Limbah</a>
          <a href="#"><i>📊</i>Lihat Laporan</a>
          <a href="#"><i>❓</i>FAQ</a>
        </div>
      </section>

      <section class="sl-card">
        <div class="sl-card-head"><h3>📦 Stok per Jenis Limbah</h3></div>
        @foreach ([['TKKS', 70], ['Cangkang', 45], ['Serat', 85]] as [$nama, $persen])
          <div class="sl-bar">
            <div class="sl-bar-label"><span>{{ $nama }}</span><b>{{ $persen }}%</b></div>
            <div class="sl-bar-track">
              <div class="sl-bar-fill {{ $persen >= 80 ? 'warn' : '' }}" style="width: {{ $persen }}%"></div>
            </div>
          </div>
        @endforeach
      </section>
    </div>
  </div>
</div>

<script>
(function () {
  const DATA = {
    harian:   { l: ['08.00','10.00','12.00','14.00','16.00','18.00','20.00','22.00'], v: [6.5,8,8.5,11,12.5,10,13,10.5] },
    mingguan: { l: ['Sen','Sel','Rab','Kam','Jum','Sab','Min'], v: [9,11,8,13,12,10,7] },
    bulanan:  { l: ['Mgg 1','Mgg 2','Mgg 3','Mgg 4'], v: [48,55,52,60] }
  };
  const svg = document.getElementById('slChart'), tip = document.getElementById('slTip');
  const W = 640, H = 260, P = { l: 40, r: 16, t: 20, b: 34 };

  function curve(pts) {
    let d = `M${pts[0][0]},${pts[0][1]}`;
    for (let i = 0; i < pts.length - 1; i++) {
      const [x0, y0] = pts[i], [x1, y1] = pts[i + 1], cx = (x0 + x1) / 2;
      d += ` C${cx},${y0} ${cx},${y1} ${x1},${y1}`;
    }
    return d;
  }

  function draw(range) {
    const { l, v } = DATA[range];
    const max = Math.ceil(Math.max(...v) / 5) * 5;
    const x = i => P.l + i * (W - P.l - P.r) / (v.length - 1);
    const y = n => H - P.b - n / max * (H - P.t - P.b);
    const pts = v.map((n, i) => [x(i), y(n)]);
    let h = '<defs><linearGradient id="slg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#b8793a" stop-opacity=".35"/><stop offset="1" stop-color="#b8793a" stop-opacity="0"/></linearGradient></defs>';
    for (let g = 0; g <= 3; g++) {
      const val = max / 3 * g;
      h += `<line x1="${P.l}" x2="${W - P.r}" y1="${y(val)}" y2="${y(val)}" stroke="#eadfce"/>
            <text x="${P.l - 8}" y="${y(val) + 4}" text-anchor="end" font-size="11" fill="#8a6f55">${Math.round(val)}</text>`;
    }
    l.forEach((t, i) => h += `<text x="${x(i)}" y="${H - 10}" text-anchor="middle" font-size="11" fill="#8a6f55">${t}</text>`);
    const line = curve(pts);
    h += `<path d="${line} L${pts[pts.length - 1][0]},${y(0)} L${pts[0][0]},${y(0)} Z" fill="url(#slg)"/>
          <path d="${line}" fill="none" stroke="#7a4a1f" stroke-width="2.5"/>`;
    pts.forEach((p, i) => h += `<circle cx="${p[0]}" cy="${p[1]}" r="5" fill="#7a4a1f" stroke="#fffdf9" stroke-width="2" data-i="${i}" style="cursor:pointer"/>`);
    svg.innerHTML = h;

    svg.querySelectorAll('circle').forEach(c => {
      c.addEventListener('mouseenter', () => {
        const i = +c.dataset.i, r = svg.getBoundingClientRect();
        tip.textContent = v[i] + ' Ton';
        tip.style.left = (pts[i][0] / W * r.width) + 'px';
        tip.style.top = (pts[i][1] / H * r.height - 38) + 'px';
        tip.style.opacity = 1;
      });
      c.addEventListener('mouseleave', () => tip.style.opacity = 0);
    });
  }

  document.querySelectorAll('#slTabs button').forEach(b => b.addEventListener('click', () => {
    document.querySelectorAll('#slTabs button').forEach(x => x.classList.remove('active'));
    b.classList.add('active'); draw(b.dataset.r);
  }));
  draw('harian');
})();
</script>

@endsection
