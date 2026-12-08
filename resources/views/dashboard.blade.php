@extends('layouts.silisa')

@section('title', 'Dashboard · SiLiSa')

@section('content')

@php
  $user  = auth()->user();
  $peran = $user->peran;

  // Tujuan tombol "Lihat Detail"
  $detailUrl = match ($peran) {
    'manajer'  => route('manajer.detail'),
    'operator' => route('stok'),
    'admin'    => route('jenis-limbah.index'),
    default    => '#',
  };
  // Tujuan "Lihat Semua" di panel peringatan
  $stokUrl = match ($peran) {
    'manajer'  => route('manajer.stok'),
    'operator' => route('stok'),
    'admin'    => route('jenis-limbah.index'),
    default    => '#',
  };
@endphp

<link rel="stylesheet" href="{{ asset('template/css/dashboard.css') }}">

<div class="sl-dash">

  {{-- Banner sambutan --}}
  <section class="sl-hero">
    <div class="sl-hero-text">
      <p class="sl-hello">Hallo, {{ $user->name }}! 👋</p>
      <h1>Selamat datang di SiLiSa</h1>
      <p class="sl-sub">Pantau dan kelola informasi limbah kelapa sawit dengan lebih mudah dan cepat.</p>
      <a href="{{ $detailUrl }}" class="sl-btn">Lihat Detail <span>→</span></a>
    </div>
  </section>

  {{-- Kartu ringkasan (angka sama dengan halaman Laporan) --}}
  <section class="sl-kpis">
    <article class="sl-kpi">
      <div class="sl-ico green">♻️</div>
      <div>
        <small>Total Dihasilkan</small>
        <strong>{{ number_format($ringkasan['dihasilkan'], 0, ',', '.') }} Ton</strong>
        <span style="color:#8a6f55;font-size:12px">5 hari terakhir</span>
      </div>
    </article>
    <article class="sl-kpi">
      <div class="sl-ico orange">🔄</div>
      <div>
        <small>Limbah Terjual</small>
        <strong>{{ number_format($ringkasan['terjual'], 0, ',', '.') }} Ton</strong>
        <span style="color:#8a6f55;font-size:12px">5 hari terakhir</span>
      </div>
    </article>
    <article class="sl-kpi">
      <div class="sl-ico green">📦</div>
      <div>
        <small>Stok Saat Ini</small>
        <strong>{{ number_format($ringkasan['sisa'], 0, ',', '.') }} Ton</strong>
        <span style="color:#8a6f55;font-size:12px">di gudang</span>
      </div>
    </article>
    <article class="sl-kpi">
      <div class="sl-ico orange">💰</div>
      <div>
        <small>Pendapatan</small>
        <strong>Rp {{ number_format($ringkasan['pendapatan'], 0, ',', '.') }}</strong>
        <span style="color:#8a6f55;font-size:12px">5 hari terakhir</span>
      </div>
    </article>
  </section>

  <div class="sl-main">
    {{-- Grafik tren --}}
    <section class="sl-card">
      <div class="sl-card-head">
        <h3>📈 Tren 5 Hari Terakhir</h3>
        <div class="sl-tabs" id="slTabs">
          <button class="active" data-r="dihasilkan">Dihasilkan</button>
          <button data-r="terjual">Terjual</button>
        </div>
      </div>
      <div class="sl-chart-wrap">
        <svg id="slChart" viewBox="0 0 640 260"></svg>
        <div id="slTip" class="sl-tip"></div>
      </div>
    </section>

    {{-- Kolom kanan --}}
    <div class="sl-side">
      <section class="sl-card">
        <div class="sl-card-head">
          <h3>🔔 Peringatan Stok</h3><a href="{{ $stokUrl }}" class="sl-link">Lihat Semua →</a>
        </div>
        @forelse ($peringatan as $p)
          <div class="sl-notif">
            <span class="sl-check">!</span>
            <div>
              <b>Stok {{ $p['nama'] }} {{ strtolower($p['status']) }}</b>
              <small>Terisi {{ $p['persen'] }}% dari kapasitas</small>
            </div>
          </div>
        @empty
          <div class="sl-notif">
            <span class="sl-check">✓</span>
            <div><b>Semua stok dalam kondisi aman</b><small>Belum ada peringatan</small></div>
          </div>
        @endforelse
      </section>

      <section class="sl-card">
        <div class="sl-card-head"><h3>⚡ Aksi Cepat</h3></div>
        <div class="sl-quick">
          @if ($peran === 'operator')
            <a href="{{ route('catat-limbah') }}"><i>📝</i>Input Data Limbah</a>
            <a href="{{ route('stok') }}"><i>📦</i>Lihat Stok</a>
          @elseif ($peran === 'manajer')
            <a href="{{ route('laporan') }}"><i>📊</i>Lihat Laporan</a>
            <a href="{{ route('manajer.stok') }}"><i>📦</i>Lihat Stok</a>
          @elseif ($peran === 'admin')
            <a href="{{ route('jenis-limbah.index') }}"><i>🗂️</i>Jenis Limbah</a>
            <a href="{{ route('pengguna.index') }}"><i>👥</i>Pengguna</a>
          @endif
          <a href="#"><i>❓</i>FAQ</a>
        </div>
      </section>

      <section class="sl-card">
        <div class="sl-card-head"><h3>📦 Stok per Jenis Limbah</h3></div>
        @foreach ($stok as $s)
          <div class="sl-bar">
            <div class="sl-bar-label"><span>{{ $s['nama'] }}</span><b>{{ $s['persen'] }}%</b></div>
            <div class="sl-bar-track">
              <div class="sl-bar-fill {{ $s['persen'] >= 80 ? 'warn' : '' }}" style="width: {{ min(100, $s['persen']) }}%"></div>
            </div>
          </div>
        @endforeach
      </section>
    </div>
  </div>
</div>

<script>
(function () {
  const G = @json($grafik);
  const DATA = {
    dihasilkan: { l: G.label, v: G.dihasilkan },
    terjual:    { l: G.label, v: G.terjual }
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
    const max = (Math.ceil(Math.max(...v) / 40) * 40) || 40;
    const x = i => P.l + i * (W - P.l - P.r) / (v.length - 1);
    const y = n => H - P.b - n / max * (H - P.t - P.b);
    const pts = v.map((n, i) => [x(i), y(n)]);
    let h = '<defs><linearGradient id="slg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#b8793a" stop-opacity=".35"/><stop offset="1" stop-color="#b8793a" stop-opacity="0"/></linearGradient></defs>';
    for (let g = 0; g <= 4; g++) {
      const val = max / 4 * g;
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
  draw('dihasilkan');
})();
</script>

@endsection