@extends('layouts.silisa')

@section('title', 'Detail Pengelolaan Limbah · SiLiSa')
@section('trail', 'Detail')

@push('styles')
<link rel="stylesheet" href="{{ asset('template/css/manajer.css') }}">
@endpush

@section('content')
@php
    $fmtAngka = fn ($n) => rtrim(rtrim(number_format((float) $n, 1, ',', '.'), '0'), ',');
    $rp       = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $tingkat  = fn ($p) => $p >= 85 ? 't-merah' : ($p >= 75 ? 't-kuning' : 't-hijau');
    $pillClass = fn ($p) => $p >= 85 ? 'bad' : ($p >= 75 ? 'warn' : 'ok');
@endphp

<div class="hd hd-aksi">
    <div class="teks">
        <span class="eb">Manajer</span>
        <h1>Detail Pengelolaan Limbah</h1>
        <p>Ringkasan produksi, penjualan, kapasitas gudang, dan tren 5 hari terakhir ({{ $periode }}).</p>
    </div>
    <div class="sl-aksi">
        <a href="{{ route('laporan') }}" class="sl-btn">Lihat Laporan</a>
        <a href="{{ route('manajer.stok') }}" class="sl-btn garis">Lihat Stok</a>
        <a href="{{ route('laporan.excel') }}" class="sl-btn garis">Ekspor Excel</a>
    </div>
</div>

<div class="sl">

    {{-- Ringkasan --}}
    <div class="sl-stats cols-4">
        <div class="op-card st" style="--d:0">
            <div class="l">Total Dihasilkan<span class="ic g"><svg class="i"><use href="#plus"/></svg></span></div>
            <div class="v"><span class="num">{{ $fmtAngka($ringkasan['dihasilkan']) }}</span><em>ton</em></div>
            <small>Akumulasi produksi tercatat</small>
        </div>
        <div class="op-card st" style="--d:1">
            <div class="l">Limbah Terjual<span class="ic a"><svg class="i"><use href="#up"/></svg></span></div>
            <div class="v"><span class="num">{{ $fmtAngka($ringkasan['terjual']) }}</span><em>ton</em></div>
            <small>{{ $ringkasan['persen_terjual'] }}% dari yang dihasilkan</small>
        </div>
        <div class="op-card st" style="--d:2">
            <div class="l">Stok Saat Ini<span class="ic g"><svg class="i"><use href="#box"/></svg></span></div>
            <div class="v"><span class="num">{{ $fmtAngka($ringkasan['sisa']) }}</span><em>ton</em></div>
            <small>Tersedia di gudang</small>
        </div>
        <div class="op-card st" style="--d:3">
            <div class="l">Total Pendapatan<span class="ic a"><svg class="i"><use href="#bar"/></svg></span></div>
            <div class="v"><span class="num rp">{{ $rp($ringkasan['pendapatan']) }}</span></div>
            <small>Dari seluruh penjualan</small>
        </div>
    </div>

    {{-- Rincian per jenis --}}
    <section class="op-card sl-card" style="--d:4">
        <div class="sl-head">
            <h2>Rincian per Jenis Limbah</h2>
        </div>
        <div class="tw" tabindex="0" role="region" aria-label="Rincian per jenis limbah">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Jenis</th>
                        <th scope="col">Dihasilkan</th>
                        <th scope="col">Terjual</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Kapasitas</th>
                        <th scope="col">Status</th>
                        <th scope="col">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stok as $s)
                        @php
                            $t = $tingkat($s['persen']);
                            $p = $pillClass($s['persen']);
                        @endphp
                        <tr>
                            <td><strong>{{ $s['nama'] }}</strong></td>
                            <td>{{ $fmtAngka($s['dihasilkan']) }} {{ $s['satuan'] }}</td>
                            <td>{{ $fmtAngka($s['terjual']) }} {{ $s['satuan'] }}</td>
                            <td><strong>{{ $fmtAngka($s['jumlah']) }} {{ $s['satuan'] }}</strong></td>
                            <td class="{{ $t }}">
                                <div class="sl-meter" role="img" aria-label="{{ $s['persen'] }}% dari kapasitas {{ $s['kapasitas'] }}">
                                    <span data-width="{{ $s['persen'] }}"></span>
                                </div>
                                <div class="sl-note">{{ $s['persen'] }}% dari {{ $fmtAngka($s['kapasitas']) }} {{ $s['satuan'] }}</div>
                            </td>
                            <td><span class="pill {{ $p }}">{{ $s['status'] }}</span></td>
                            <td>{{ $rp($s['pendapatan']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="sl-empty">Belum ada jenis limbah aktif.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th scope="row">Total</th>
                        <td>{{ $fmtAngka($ringkasan['dihasilkan']) }} ton</td>
                        <td>{{ $fmtAngka($ringkasan['terjual']) }} ton</td>
                        <td>{{ $fmtAngka($ringkasan['sisa']) }} ton</td>
                        <td>{{ $fmtAngka($stok->sum('kapasitas')) }} ton</td>
                        <td></td>
                        <td>{{ $rp($ringkasan['pendapatan']) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <div class="sl-split">
        {{-- Grafik per hari --}}
        <section class="op-card" style="--d:5">
            <div class="sl-head">
                <h2>Dihasilkan vs Terjual (5 Hari Terakhir)</h2>
            </div>
            <div class="sl-dt-bars">
                @foreach ($harian as $h)
                    <div class="sl-dt-group">
                        <div class="sl-dt-pair">
                            <div class="sl-dt-col a" data-height="{{ round($h['dihasilkan'] / $harianMaks * 85, 1) }}"><span>{{ $fmtAngka($h['dihasilkan']) }}</span></div>
                            <div class="sl-dt-col b" data-height="{{ round($h['terjual'] / $harianMaks * 85, 1) }}"><span>{{ $fmtAngka($h['terjual']) }}</span></div>
                        </div>
                        <div class="sl-dt-label">{{ $h['label'] }}</div>
                    </div>
                @endforeach
            </div>
            <div class="sl-dt-legend">
                <span><i class="a"></i>Dihasilkan (ton)</span>
                <span><i class="b"></i>Terjual (ton)</span>
            </div>
        </section>

        {{-- Perlu perhatian --}}
        <section class="op-card" style="--d:6">
            <div class="sl-head">
                <h2>Perlu Perhatian</h2>
            </div>
            <div class="sl-alerts">
                @forelse ($perhatian as $p)
                    <div class="sl-alert-item warn">
                        <span class="sl-alert-dot">!</span>
                        <div>
                            <b>{{ $p['nama'] }} ({{ $p['persen'] }}%)</b>
                            <small>Stok {{ $fmtAngka($p['jumlah']) }} dari kapasitas {{ $fmtAngka($p['kapasitas']) }} {{ $p['satuan'] }}</small>
                        </div>
                    </div>
                @empty
                    <div class="sl-alert-item ok">
                        <span class="sl-alert-dot">✓</span>
                        <div>
                            <b>Semua stok dalam kondisi aman</b>
                            <small>Tidak ada kapasitas yang melewati 75%</small>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('template/js/manajer.js') }}" defer></script>
@endpush
