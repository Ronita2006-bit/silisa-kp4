@extends('layouts.silisa')

@section('title', 'Stok · SiLiSa')
@section('trail', 'Stok')

@push('styles')
<link rel="stylesheet" href="{{ asset('template/css/manajer.css') }}">
@endpush

@section('content')
@php
    $daftarStok = collect($stok);
    $satuan     = $daftarStok->first()['satuan'] ?? 'ton';
    $fmtAngka   = fn ($n) => rtrim(rtrim(number_format((float) $n, 1, ',', '.'), '0'), ',');
    $tingkat    = fn ($p) => $p >= 85 ? 't-merah' : ($p >= 75 ? 't-kuning' : 't-hijau');
    $pillClass  = fn ($p) => $p >= 85 ? 'bad' : ($p >= 75 ? 'warn' : 'ok');
@endphp

<div class="hd">
    <span class="eb">Manajer</span>
    <h1>Stok Limbah</h1>
    <p>Pemantauan kapasitas gudang, sisa ruang penyimpanan, dan estimasi nilai stok aktual dari database.</p>
</div>

<div class="sl">

    {{-- Ringkasan Stok --}}
    <div class="sl-stats cols-4">
        <div class="op-card st" style="--d:0">
            <div class="l">Total Stok<span class="ic g"><svg class="i"><use href="#box"/></svg></span></div>
            <div class="v"><span class="num">{{ $fmtAngka($totalStok) }}</span><em>{{ $satuan }}</em></div>
            <small>Dari {{ $daftarStok->count() }} jenis limbah aktif</small>
        </div>
        <div class="op-card st" style="--d:1">
            <div class="l">Sisa Ruang Gudang<span class="ic a"><svg class="i"><use href="#hex"/></svg></span></div>
            <div class="v"><span class="num">{{ $fmtAngka($totalRuang) }}</span><em>{{ $satuan }}</em></div>
            <small>Kapasitas tersedia untuk produksi baru</small>
        </div>
        <div class="op-card st" style="--d:2">
            <div class="l">Perlu Perhatian<span class="ic r"><svg class="i"><use href="#al"/></svg></span></div>
            <div class="v"><span class="num">{{ $perhatian->count() }}</span><em>Kategori</em></div>
            <small>Kapasitas terisi ≥ 75%</small>
        </div>
        <div class="op-card st" style="--d:3">
            <div class="l">Estimasi Nilai Stok<span class="ic a"><svg class="i"><use href="#bar"/></svg></span></div>
            <div class="v"><span class="num rp">Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}</span></div>
            <small>Berdasarkan harga standar aktif</small>
        </div>
    </div>

    {{-- Komposisi & Peringatan Kapasitas --}}
    <div class="sl-split">
        <section class="op-card" style="--d:4">
            <div class="sl-head">
                <h2>Komposisi Stok Gudang</h2>
                <small>Proporsi tiap jenis terhadap total stok saat ini</small>
            </div>
            <div class="sl-bars">
                @forelse ($daftarStok as $s)
                    @php
                        $porsi = $totalStok > 0 ? round(($s['jumlah'] / $totalStok) * 100) : 0;
                        $t = $tingkat($s['persen']);
                    @endphp
                    <div class="{{ $t }}">
                        <div class="sl-bar-top">
                            <span>{{ $s['nama'] }}</span>
                            <small>{{ $fmtAngka($s['jumlah']) }} {{ $s['satuan'] }} (<b>{{ $porsi }}%</b>)</small>
                        </div>
                        <div class="sl-meter" style="width:100%" role="img" aria-label="{{ $porsi }}% dari total stok">
                            <span data-width="{{ $porsi }}"></span>
                        </div>
                    </div>
                @empty
                    <p class="sl-empty">Belum ada jenis limbah aktif.</p>
                @endforelse
            </div>
        </section>

        <section class="op-card" style="--d:5">
            <div class="sl-head">
                <h2>Peringatan Kapasitas</h2>
                <small>Ambang batas ≥ 75%</small>
            </div>
            <div class="sl-alerts">
                @forelse ($perhatian as $p)
                    <div class="sl-alert-item warn">
                        <span class="sl-alert-dot">!</span>
                        <div>
                            <b>{{ $p['nama'] }} ({{ $p['persen'] }}%)</b>
                            <small>Sisa ruang {{ $fmtAngka($p['ruang']) }} {{ $p['satuan'] }} · Segera jadwalkan penjualan</small>
                        </div>
                    </div>
                @empty
                    <div class="sl-alert-item ok">
                        <span class="sl-alert-dot">✓</span>
                        <div>
                            <b>Semua kapasitas masih aman</b>
                            <small>Belum ada jenis limbah yang melewati 75% kapasitas</small>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- Tabel Rincian Stok --}}
    <section class="op-card sl-card" style="--d:6">
        <div class="sl-head">
            <h2>Rincian Stok per Jenis Limbah</h2>
            <small>Stok = total dihasilkan dikurangi total terjual (otomatis)</small>
        </div>

        <div class="tw" tabindex="0" role="region" aria-label="Tabel stok limbah">
            <table>
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Jenis Limbah</th>
                        <th scope="col">Dihasilkan</th>
                        <th scope="col">Terjual</th>
                        <th scope="col">Stok ({{ $satuan }})</th>
                        <th scope="col">Sisa Ruang</th>
                        <th scope="col">Kapasitas</th>
                        <th scope="col">Estimasi Nilai</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarStok as $s)
                        @php
                            $t   = $tingkat($s['persen']);
                            $p   = $pillClass($s['persen']);
                            $sat = $s['satuan'] ?? $satuan;
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $s['nama'] }}</strong></td>
                            <td>{{ $fmtAngka($s['dihasilkan']) }} {{ $sat }}</td>
                            <td>{{ $fmtAngka($s['terjual']) }} {{ $sat }}</td>
                            <td><strong>{{ $fmtAngka($s['jumlah']) }}</strong></td>
                            <td>{{ $fmtAngka($s['ruang']) }} {{ $sat }}</td>
                            <td class="{{ $t }}">
                                <div class="sl-meter" role="img" aria-label="{{ $s['persen'] }}% dari kapasitas {{ $s['kapasitas'] }} {{ $sat }}">
                                    <span data-width="{{ $s['persen'] }}"></span>
                                </div>
                                <div class="sl-note">{{ $s['persen'] }}% dari {{ $fmtAngka($s['kapasitas']) }} {{ $sat }}</div>
                            </td>
                            <td>Rp {{ number_format($s['nilai_stok'], 0, ',', '.') }}</td>
                            <td><span class="pill {{ $p }}">{{ $s['status'] }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="sl-empty">Belum ada data stok limbah.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script src="{{ asset('template/js/manajer.js') }}" defer></script>
@endpush
