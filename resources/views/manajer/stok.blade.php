@extends('layouts.silisa')

@section('title', 'Stok · SiLiSa')
@section('trail', 'Stok')

@push('styles')
<link rel="stylesheet" href="{{ asset('template/css/manajer.css') }}">
@endpush

@section('content')
@php
    $daftarStok = collect($stok);
    $totalStok  = $daftarStok->sum('jumlah');
    $perhatian  = $daftarStok->filter(fn ($s) => $s['persen'] >= 75)->count();
    $satuan     = $daftarStok->first()['satuan'] ?? 'ton';
    $tingkat    = fn ($p) => $p >= 85 ? 't-merah' : ($p >= 75 ? 't-kuning' : 't-hijau');
    $pillClass  = fn ($p) => $p >= 85 ? 'bad' : ($p >= 75 ? 'warn' : 'ok');
@endphp

<div class="sl">

    {{-- Ringkasan Stok --}}
    <div class="sl-stats">
        <div class="op-card st" style="--d:0">
            <div class="l">Total Stok</div>
            <div class="v"><span class="num">{{ number_format($totalStok, 0, ',', '.') }}</span><em>{{ $satuan }}</em></div>
            <small>Akumulasi seluruh jenis limbah</small>
        </div>
        <div class="op-card st" style="--d:1">
            <div class="l">Jenis Limbah</div>
            <div class="v"><span class="num">{{ $daftarStok->count() }}</span><em>Kategori</em></div>
            <small>Terdata dalam inventaris gudang</small>
        </div>
        <div class="op-card st" style="--d:2">
            <div class="l">Perlu Perhatian</div>
            <div class="v"><span class="num">{{ $perhatian }}</span><em>Kategori</em></div>
            <small>Kapasitas terisi ≥ 75%</small>
        </div>
    </div>

    {{-- Tabel Stok --}}
    <section class="op-card sl-card" style="--d:3">
        <div class="sl-head">
            <h2>Rincian Stok Limbah</h2>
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
                        <th scope="col">Kapasitas</th>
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
                            <td>{{ $s['nama'] }}</td>
                            <td>{{ number_format($s['dihasilkan'], 0, ',', '.') }}</td>
                            <td>{{ number_format($s['terjual'], 0, ',', '.') }}</td>
                            <td><strong>{{ number_format($s['jumlah'], 0, ',', '.') }}</strong></td>
                            <td class="{{ $t }}">
                                <div class="sl-meter" role="img" aria-label="{{ $s['persen'] }}% dari kapasitas {{ $s['kapasitas'] }} {{ $sat }}">
                                    <span data-width="{{ $s['persen'] }}"></span>
                                </div>
                                <div class="sl-note">{{ $s['persen'] }}% dari {{ number_format($s['kapasitas'], 0, ',', '.') }} {{ $sat }}</div>
                            </td>
                            <td><span class="pill {{ $p }}">{{ $s['status'] }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="sl-empty">Belum ada data stok limbah.</td></tr>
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