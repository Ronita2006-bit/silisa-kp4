@extends('layouts.silisa')

@section('title', 'Detail · SiLiSa')

@section('content')

<link rel="stylesheet" href="{{ asset('template/css/dashboard.css') }}">

<style>
  .dt-top { display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap; margin-bottom:18px; }
  .dt-top h1 { margin:0 0 4px; }
  .dt-top p { margin:0; color:#8a6f55; font-size:14px; }
  .dt-actions { display:flex; gap:8px; flex-wrap:wrap; }
  .dt-actions a { padding:9px 16px; border-radius:10px; font-size:14px; text-decoration:none; font-weight:600;
                  background:#7a4a1f; color:#fff; }
  .dt-actions a.alt { background:#fffdf9; color:#7a4a1f; border:1px solid #d9c7ad; }

  .dt-money { font-size:22px !important; line-height:1.2; white-space:nowrap; }

  .dt-table-wrap { overflow-x:auto; }
  .dt-table { width:100%; border-collapse:collapse; }
  .dt-table th { text-align:left; color:#8a6f55; font-weight:600; font-size:12px !important; text-transform:uppercase;
                 padding:10px 12px; border-bottom:1px solid #eadfce; white-space:nowrap; }
  .dt-table td { padding:12px; border-bottom:1px solid #f3ebde; white-space:nowrap;
                 font-family:inherit !important; font-size:14px !important; font-weight:500 !important; line-height:1.4 !important; color:#3b2a18; }
  .dt-table td b { font-size:14px !important; font-weight:700 !important; }
  .dt-table td.dt-n, .dt-table th.dt-n { text-align:right; }
  .dt-table tfoot td { font-weight:700 !important; border-bottom:0; background:#faf5ec; }

  .dt-badge { display:inline-block; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:600; }
  .dt-badge.ok { background:#e3f1e3; color:#2e6b34; }
  .dt-badge.warn { background:#fdf0cf; color:#8a6410; }
  .dt-badge.danger { background:#fbdcd8; color:#9b2c20; }
  .dt-mini { width:90px; height:8px; background:#eadfce; border-radius:6px; overflow:hidden; display:inline-block; vertical-align:middle; margin-right:8px; }
  .dt-mini i { display:block; height:100%; background:#7a4a1f; }
  .dt-mini i.warn { background:#d89a2b; }
  .dt-mini i.danger { background:#c0392b; }

  .dt-bars { display:flex; align-items:flex-end; gap:18px; height:220px; padding:24px 6px 0; }
  .dt-bargroup { flex:1; display:flex; flex-direction:column; align-items:center; height:100%; justify-content:flex-end; }
  .dt-pair { display:flex; align-items:flex-end; gap:5px; height:100%; width:100%; justify-content:center; }
  .dt-pair div { width:28px; border-radius:6px 6px 0 0; position:relative; min-height:2px; }
  .dt-pair .a { background:#7a4a1f; }
  .dt-pair .b { background:#d89a2b; }
  .dt-pair span { position:absolute; top:-18px; left:50%; transform:translateX(-50%); font-size:11px !important; font-family:inherit !important; font-weight:500; color:#5b4630; }
  .dt-bartxt { margin-top:8px; font-size:12px; color:#8a6f55; }
  .dt-legend { display:flex; gap:16px; font-size:12px; color:#5b4630; margin-top:10px; }
  .dt-legend i { display:inline-block; width:10px; height:10px; border-radius:3px; margin-right:6px; }

  .dt-warn { display:flex; gap:10px; align-items:flex-start; padding:12px 0; border-bottom:1px solid #f3ebde; }
  .dt-warn:last-child { border-bottom:0; }
  .dt-grid { display:grid; grid-template-columns: 1.4fr 1fr; gap:18px; margin-top:18px; }
  @media (max-width: 900px) { .dt-grid { grid-template-columns: 1fr; } }
</style>

<div class="sl-dash">

  <div class="dt-top">
    <div>
      <h1>Detail Pengelolaan Limbah</h1>
      <p>Periode {{ $periode }} · 5 hari terakhir</p>
    </div>
    <div class="dt-actions">
      <a href="{{ route('laporan') }}">📊 Lihat Laporan</a>
      <a href="{{ route('manajer.stok') }}" class="alt">📦 Lihat Stok</a>
      <a href="{{ route('laporan.excel') }}" class="alt">⬇️ Ekspor Excel</a>
    </div>
  </div>

  {{-- Ringkasan --}}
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
        <span style="color:#8a6f55;font-size:12px">{{ $ringkasan['persen_terjual'] }}% dari yang dihasilkan</span>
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
        <strong class="dt-money">Rp {{ number_format($ringkasan['pendapatan'], 0, ',', '.') }}</strong>
        <span style="color:#8a6f55;font-size:12px">5 hari terakhir</span>
      </div>
    </article>
  </section>

  {{-- Rincian per jenis --}}
  <section class="sl-card" style="margin-top:18px">
    <div class="sl-card-head"><h3>🗂️ Rincian per Jenis Limbah</h3></div>
    <div class="dt-table-wrap">
      <table class="dt-table">
        <thead>
          <tr>
            <th>Jenis</th>
            <th class="dt-n">Dihasilkan</th>
            <th class="dt-n">Terjual</th>
            <th class="dt-n">Stok</th>
            <th class="dt-n">Kapasitas</th>
            <th>Terisi</th>
            <th>Status</th>
            <th class="dt-n">Pendapatan</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($stok as $s)
            <tr>
              <td><b>{{ $s['nama'] }}</b></td>
              <td class="dt-n">{{ number_format($s['dihasilkan'], 0, ',', '.') }} t</td>
              <td class="dt-n">{{ number_format($s['terjual'], 0, ',', '.') }} t</td>
              <td class="dt-n">{{ number_format($s['jumlah'], 0, ',', '.') }} t</td>
              <td class="dt-n">{{ number_format($s['kapasitas'], 0, ',', '.') }} t</td>
              <td>
                <span class="dt-mini"><i class="{{ $s['level'] === 'ok' ? '' : $s['level'] }}" style="width: {{ min(100, $s['persen']) }}%"></i></span>{{ $s['persen'] }}%
              </td>
              <td><span class="dt-badge {{ $s['level'] }}">{{ $s['status'] }}</span></td>
              <td class="dt-n">Rp {{ number_format($s['pendapatan'], 0, ',', '.') }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <td>Total</td>
            <td class="dt-n">{{ number_format($ringkasan['dihasilkan'], 0, ',', '.') }} t</td>
            <td class="dt-n">{{ number_format($ringkasan['terjual'], 0, ',', '.') }} t</td>
            <td class="dt-n">{{ number_format($ringkasan['sisa'], 0, ',', '.') }} t</td>
            <td class="dt-n">{{ number_format($stok->sum('kapasitas'), 0, ',', '.') }} t</td>
            <td></td>
            <td></td>
            <td class="dt-n">Rp {{ number_format($ringkasan['pendapatan'], 0, ',', '.') }}</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </section>

  <div class="dt-grid">
    {{-- Grafik per hari --}}
    <section class="sl-card">
      <div class="sl-card-head"><h3>📈 Dihasilkan vs Terjual per Hari</h3></div>
      <div class="dt-bars">
        @foreach ($harian as $h)
          <div class="dt-bargroup">
            <div class="dt-pair">
              <div class="a" style="height: {{ $h['dihasilkan'] / $harianMaks * 85 }}%"><span>{{ $h['dihasilkan'] }}</span></div>
              <div class="b" style="height: {{ $h['terjual'] / $harianMaks * 85 }}%"><span>{{ $h['terjual'] }}</span></div>
            </div>
            <div class="dt-bartxt">Tgl {{ $h['label'] }}</div>
          </div>
        @endforeach
      </div>
      <div class="dt-legend">
        <span><i style="background:#7a4a1f"></i>Dihasilkan (ton)</span>
        <span><i style="background:#d89a2b"></i>Terjual (ton)</span>
      </div>
    </section>

    {{-- Perlu perhatian --}}
    <section class="sl-card">
      <div class="sl-card-head"><h3>⚠️ Perlu Perhatian</h3></div>
      @forelse ($perhatian as $p)
        <div class="dt-warn">
          <span class="dt-badge {{ $p['level'] }}">{{ $p['persen'] }}%</span>
          <div>
            <b>{{ $p['nama'] }}</b> {{ strtolower($p['status']) }}
            <div style="color:#8a6f55;font-size:13px">
              Stok {{ number_format($p['jumlah'], 0, ',', '.') }} dari kapasitas {{ number_format($p['kapasitas'], 0, ',', '.') }} ton
            </div>
          </div>
        </div>
      @empty
        <div class="dt-warn">
          <span class="dt-badge ok">✓</span>
          <div><b>Semua stok dalam kondisi aman</b></div>
        </div>
      @endforelse
    </section>
  </div>

</div>

@endsection