@extends('layouts.silisa')

@section('title', 'Dashboard · SiLiSa')
@section('trail', 'Dashboard')

@section('content')

@php
  $user  = auth()->user();
  $peran = $user->peran;

  $fmtAngka = fn ($n) => rtrim(rtrim(number_format((float) $n, 1, ',', '.'), '0'), ',');
  $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');

  $primaryUrl = match ($peran) {
    'manajer'  => route('laporan'),
    'operator' => route('catat-limbah'),
    default    => '#',
  };
  $primaryLabel = $peran === 'manajer' ? 'Lihat Laporan' : 'Catat Limbah';

  $stokUrl = match ($peran) {
    'manajer'  => route('manajer.stok'),
    'operator' => route('stok'),
    default    => '#',
  };
@endphp

<link rel="stylesheet" href="{{ asset('template/css/dashboard.css') }}">

<div class="sl-dash">

  {{-- Banner sambutan --}}
  <section class="op-card sl-hero" style="--d:0">
    <div class="sl-hero-text">
      <span class="eb">Dashboard {{ ucfirst($peran) }}</span>
      <h1>Halo, {{ $user->name }}</h1>
      <p class="sl-sub">Pantau produksi limbah sawit, kapasitas gudang, dan ringkasan penjualan dalam satu tampilan.</p>
      <div class="sl-hero-actions">
        <a href="{{ $primaryUrl }}" class="op-btn">
          {{ $primaryLabel }}
          <svg class="i" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        <a href="{{ $stokUrl }}" class="sl-btn-sec">Lihat Stok</a>
      </div>
    </div>
    @if (file_exists(public_path('template/img/pabrik.png')))
      <img class="sl-hero-art" src="{{ asset('template/img/pabrik.png') }}" alt="Ilustrasi pabrik sawit SiLiSa">
    @endif
  </section>

  {{-- Kartu ringkasan --}}
  <section class="sl-kpis">
    <article class="op-card st" style="--d:1">
      <div class="l">Total Dihasilkan<span class="ic g"><svg class="i"><use href="#plus"/></svg></span></div>
      <div class="v">
        <span class="num" data-count="{{ $ringkasan['dihasilkan'] }}" data-dec="{{ fmod($ringkasan['dihasilkan'], 1) == 0 ? '0' : '1' }}">{{ $fmtAngka($ringkasan['dihasilkan']) }}</span>
        <em>ton</em>
      </div>
      <small>Akumulasi catatan limbah</small>
    </article>

    <article class="op-card st" style="--d:2">
      <div class="l">Limbah Terjual<span class="ic a"><svg class="i"><use href="#up"/></svg></span></div>
      <div class="v">
        <span class="num" data-count="{{ $ringkasan['terjual'] }}" data-dec="{{ fmod($ringkasan['terjual'], 1) == 0 ? '0' : '1' }}">{{ $fmtAngka($ringkasan['terjual']) }}</span>
        <em>ton</em>
      </div>
      <small>Keluar ke mitra pembeli</small>
    </article>

    <article class="op-card st" style="--d:3">
      <div class="l">Stok Saat Ini<span class="ic g"><svg class="i"><use href="#box"/></svg></span></div>
      <div class="v">
        <span class="num" data-count="{{ $ringkasan['sisa'] }}" data-dec="{{ fmod($ringkasan['sisa'], 1) == 0 ? '0' : '1' }}">{{ $fmtAngka($ringkasan['sisa']) }}</span>
        <em>ton</em>
      </div>
      <small>{{ $stok->count() }} jenis limbah aktif</small>
    </article>

    <article class="op-card st" style="--d:4">
      <div class="l">Total Pendapatan<span class="ic a"><svg class="i"><use href="#bar"/></svg></span></div>
      <div class="v">
        <span class="num rp">{{ $rp($ringkasan['pendapatan']) }}</span>
      </div>
      <small>Dari penjualan tercatat</small>
    </article>
  </section>

  <div class="sl-main">
    {{-- Kolom kiri: grafik tren & transaksi terbaru --}}
    <div class="sl-col">
      <section class="op-card" style="--d:5">
        <div class="sl-card-head">
          <h2>Tren 5 Hari Terakhir</h2>
          <div class="sl-tabs" id="slTabs">
            <button type="button" class="active" data-r="dihasilkan">Dihasilkan</button>
            <button type="button" data-r="terjual">Terjual</button>
          </div>
        </div>
        <div class="sl-chart-wrap">
          <svg id="slChart" viewBox="0 0 640 250" role="img" aria-label="Grafik tren limbah 5 hari terakhir"></svg>
          <div id="slTip" class="sl-tip"></div>
        </div>
      </section>

      <section class="op-card sl-table-card" style="--d:6">
        <div class="sl-card-head">
          <h2>Penjualan Terbaru</h2>
          @if ($peran === 'operator')
            <a href="{{ route('penjualan-keluar') }}" class="sl-link">Lihat semua →</a>
          @else
            <a href="{{ route('laporan') }}" class="sl-link">Lihat laporan →</a>
          @endif
        </div>
        <div class="tw" tabindex="0" role="region" aria-label="Penjualan terbaru">
          <table>
            <thead>
              <tr>
                <th scope="col">Tanggal</th>
                <th scope="col">Jenis</th>
                <th scope="col">Jumlah</th>
                <th scope="col">Total</th>
                <th scope="col">Pembeli</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($penjualanTerbaru as $jual)
                <tr>
                  <td>{{ $jual->tanggal?->format('d M') ?? '-' }}</td>
                  <td>{{ $jual->jenisLimbah->nama ?? '-' }}</td>
                  <td>{{ $fmtAngka($jual->jumlah) }} ton</td>
                  <td>{{ $rp($jual->jumlah * $jual->harga_per_ton) }}</td>
                  <td>{{ $jual->pembeli->nama ?? '-' }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" style="color:var(--mut)">Belum ada transaksi penjualan tercatat.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>
    </div>

    {{-- Kolom kanan: aksi cepat, peringatan, dan kapasitas stok --}}
    <div class="sl-side">
      <section class="op-card" style="--d:5">
        <div class="sl-card-head"><h2>Aksi Cepat</h2></div>
        <div class="sl-quick">
          @if ($peran === 'operator')
            <a href="{{ route('catat-limbah') }}">
              <span class="ic g"><svg class="i"><use href="#plus"/></svg></span>
              <span>Catat Limbah</span>
            </a>
            <a href="{{ route('penjualan-keluar') }}">
              <span class="ic a"><svg class="i"><use href="#up"/></svg></span>
              <span>Penjualan Keluar</span>
            </a>
            <a href="{{ route('stok') }}">
              <span class="ic g"><svg class="i"><use href="#box"/></svg></span>
              <span>Stok Limbah</span>
            </a>
            <a href="{{ route('pembeli') }}">
              <span class="ic a"><svg class="i"><use href="#usr"/></svg></span>
              <span>Data Pembeli</span>
            </a>
          @else
            <a href="{{ route('manajer.stok') }}">
              <span class="ic g"><svg class="i"><use href="#box"/></svg></span>
              <span>Stok Limbah</span>
            </a>
            <a href="{{ route('laporan') }}">
              <span class="ic a"><svg class="i"><use href="#doc"/></svg></span>
              <span>Laporan</span>
            </a>
          @endif
        </div>
      </section>

      <section class="op-card" style="--d:6">
        <div class="sl-card-head">
          <h2>Peringatan Stok</h2>
          <a href="{{ $stokUrl }}" class="sl-link">Detail →</a>
        </div>
        <div class="sl-notifs">
          @forelse ($peringatan as $p)
            <div class="sl-notif warn">
              <span class="sl-notif-badge">!</span>
              <div>
                <b>Stok {{ $p['nama'] }} {{ strtolower($p['status']) }}</b>
                <small>{{ $fmtAngka($p['jumlah']) }} / {{ $fmtAngka($p['kapasitas']) }} {{ $p['satuan'] }} ({{ $p['persen'] }}%)</small>
              </div>
            </div>
          @empty
            <div class="sl-notif ok">
              <span class="sl-notif-badge">✓</span>
              <div>
                <b>Semua stok dalam kondisi aman</b>
                <small>Tidak ada kapasitas di atas 80%</small>
              </div>
            </div>
          @endforelse
        </div>
      </section>

      <section class="op-card" style="--d:7">
        <div class="sl-card-head"><h2>Kapasitas Gudang</h2></div>
        <div class="sl-bars">
          @forelse ($stok as $s)
            <div>
              <div class="sl-bar-label">
                <span>{{ $s['nama'] }}</span>
                <small>{{ $fmtAngka($s['jumlah']) }} / {{ $fmtAngka($s['kapasitas']) }} {{ $s['satuan'] }} (<b>{{ $s['persen'] }}%</b>)</small>
              </div>
              <div class="sl-bar-track" role="img" aria-label="{{ $s['nama'] }} terisi {{ $s['persen'] }} persen">
                <div class="sl-bar-fill {{ $s['persen'] >= 95 ? 'danger' : ($s['persen'] >= 80 ? 'warn' : '') }}" style="width: {{ min(100, $s['persen']) }}%"></div>
              </div>
            </div>
          @empty
            <p style="color:var(--mut);margin:0">Belum ada jenis limbah aktif.</p>
          @endforelse
        </div>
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
  if (!svg) return;
  const W = 640, H = 250, P = { l: 44, r: 18, t: 20, b: 34 };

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
    const maxVal = Math.max(...v, 0);
    const max = maxVal > 0 ? Math.ceil(maxVal / 20) * 20 : 40;
    const stepX = v.length > 1 ? (W - P.l - P.r) / (v.length - 1) : 0;
    const x = i => P.l + i * stepX;
    const y = n => H - P.b - n / max * (H - P.t - P.b);
    const pts = v.map((n, i) => [x(i), y(n)]);

    let h = '<defs><linearGradient id="slg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#e07b2a" stop-opacity=".32"/><stop offset="1" stop-color="#e07b2a" stop-opacity="0"/></linearGradient></defs>';
    for (let g = 0; g <= 4; g++) {
      const val = max / 4 * g;
      h += `<line x1="${P.l}" x2="${W - P.r}" y1="${y(val)}" y2="${y(val)}" stroke="var(--line)"/>
            <text x="${P.l - 10}" y="${y(val) + 4}" text-anchor="end" font-size="11" fill="var(--mut)">${Math.round(val)}</text>`;
    }
    l.forEach((t, i) => {
      h += `<text x="${x(i)}" y="${H - 10}" text-anchor="middle" font-size="11" fill="var(--mut)">${t}</text>`;
    });

    const line = curve(pts);
    h += `<path d="${line} L${pts[pts.length - 1][0]},${y(0)} L${pts[0][0]},${y(0)} Z" fill="url(#slg)"/>
          <path d="${line}" fill="none" stroke="var(--acc)" stroke-width="2.75" stroke-linecap="round"/>`;
    pts.forEach((p, i) => {
      h += `<circle cx="${p[0]}" cy="${p[1]}" r="5.5" fill="var(--acc)" stroke="var(--card)" stroke-width="2.5" data-i="${i}" style="cursor:pointer"/>`;
    });
    svg.innerHTML = h;

    svg.querySelectorAll('circle').forEach(c => {
      c.addEventListener('mouseenter', () => {
        const i = +c.dataset.i, r = svg.getBoundingClientRect();
        const angka = Number(v[i]).toLocaleString('id-ID', { maximumFractionDigits: 2 });
        tip.textContent = `${l[i]}: ${angka} ton`;
        tip.style.left = (pts[i][0] / W * r.width) + 'px';
        tip.style.top = (pts[i][1] / H * r.height - 40) + 'px';
        tip.style.opacity = 1;
      });
      c.addEventListener('mouseleave', () => { tip.style.opacity = 0; });
    });
  }

  document.querySelectorAll('#slTabs button').forEach(b => b.addEventListener('click', () => {
    document.querySelectorAll('#slTabs button').forEach(x => x.classList.remove('active'));
    b.classList.add('active');
    draw(b.dataset.r);
  }));
  draw('dihasilkan');
})();
</script>

@endsection
