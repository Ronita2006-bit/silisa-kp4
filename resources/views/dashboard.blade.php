@extends('layouts.silisa')

@section('title', 'Dashboard · SiLiSa')
@section('trail', 'Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('template/css/dashboard.css') }}">
@endpush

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
          <svg id="slChart" viewBox="0 0 640 250" data-grafik='@json($grafik)' role="img" aria-label="Grafik tren limbah 5 hari terakhir"></svg>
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
@endsection

@push('scripts')
<script src="{{ asset('template/js/dashboard.js') }}" defer></script>
@endpush
