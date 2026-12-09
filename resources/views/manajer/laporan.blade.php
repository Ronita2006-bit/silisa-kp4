@extends('layouts.silisa')

@section('title', 'Laporan · SiLiSa')
@section('trail', 'Laporan')

@push('styles')
<link rel="stylesheet" href="{{ asset('template/css/manajer.css') }}">
@endpush

@section('content')
@php
    $daftarLaporan = collect($laporan);
    $satuan = $daftarLaporan->first()['satuan'] ?? 'ton';
@endphp

<div class="sl">

    {{-- Ringkasan Laporan --}}
    <div class="sl-stats cols-4">
        <div class="op-card st" style="--d:0">
            <div class="l">Total Dihasilkan</div>
            <div class="v"><span class="num">{{ number_format($total['dihasilkan'], 0, ',', '.') }}</span><em>{{ $satuan }}</em></div>
            <small>Periode {{ $periode }}</small>
        </div>
        <div class="op-card st" style="--d:1">
            <div class="l">Total Terjual</div>
            <div class="v"><span class="num">{{ number_format($total['terjual'], 0, ',', '.') }}</span><em>{{ $satuan }}</em></div>
            <small>Tersalurkan ke mitra pembeli</small>
        </div>
        <div class="op-card st" style="--d:2">
            <div class="l">Stok Saat Ini</div>
            <div class="v"><span class="num">{{ number_format($total['jumlah'], 0, ',', '.') }}</span><em>{{ $satuan }}</em></div>
            <small>Sisa stok tersedia</small>
        </div>
        <div class="op-card st" style="--d:3">
            <div class="l">Total Pendapatan</div>
            <div class="v"><span class="num rp">Rp {{ number_format($total['pendapatan'], 0, ',', '.') }}</span></div>
            <small>Akumulasi penjualan limbah</small>
        </div>
    </div>

    {{-- Rekap Tabel Laporan --}}
    <section class="op-card sl-card" style="--d:4">
        <div class="sl-head">
            <h2>Rekap {{ $periode }}</h2>
            <div class="sl-aksi">
                <button type="button" class="sl-btn" data-action="print">Ekspor PDF</button>
                <a href="{{ route('laporan.excel') }}" class="sl-btn garis">Ekspor Excel</a>
            </div>
        </div>

        <div class="tw" tabindex="0" role="region" aria-label="Tabel laporan limbah">
            <table>
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Jenis Limbah</th>
                        <th scope="col">Dihasilkan ({{ $satuan }})</th>
                        <th scope="col">Terjual ({{ $satuan }})</th>
                        <th scope="col">Stok ({{ $satuan }})</th>
                        <th scope="col">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarLaporan as $s)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $s['nama'] }}</td>
                            <td>{{ number_format($s['dihasilkan'], 0, ',', '.') }}</td>
                            <td>{{ number_format($s['terjual'], 0, ',', '.') }}</td>
                            <td>{{ number_format($s['jumlah'], 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($s['pendapatan'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="sl-empty">Belum ada data laporan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th scope="row" colspan="2">Total</th>
                        <td>{{ number_format($total['dihasilkan'], 0, ',', '.') }}</td>
                        <td>{{ number_format($total['terjual'], 0, ',', '.') }}</td>
                        <td>{{ number_format($total['jumlah'], 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($total['pendapatan'], 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script src="{{ asset('template/js/manajer.js') }}" defer></script>
@endpush