@extends('layouts.silisa')

@section('title', 'Laporan · SiLiSa')
@section('trail', 'Laporan')

@push('styles')
<link rel="stylesheet" href="{{ asset('template/css/manajer.css') }}">
@endpush

@section('content')
@php
    $daftarLaporan = collect($laporan);
    $satuan   = $daftarLaporan->first()['satuan'] ?? 'ton';
    $fmtAngka = fn ($n) => rtrim(rtrim(number_format((float) $n, 1, ',', '.'), '0'), ',');
    $rp       = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
@endphp

<div class="hd hd-aksi">
    <div class="teks">
        <span class="eb">Manajer</span>
        <h1>Laporan Limbah</h1>
        <p>Rekap produksi, penjualan, stok gudang, dan ringkasan mitra pembeli ({{ $periode }}).</p>
    </div>
    <div class="sl-aksi">
        <button type="button" class="sl-btn" data-action="print">Ekspor PDF</button>
        <a href="{{ route('laporan.excel', array_filter(['dari' => $dari, 'sampai' => $sampai])) }}" class="sl-btn garis">Ekspor Excel</a>
    </div>
</div>

<div class="sl">

    {{-- Filter Periode --}}
    <section class="op-card sl-filter" style="--d:0">
        <form class="sl-filter-form" method="GET" action="{{ route('laporan') }}">
            <div class="sl-filter-field">
                <label for="lap-dari">Dari tanggal</label>
                <input type="date" id="lap-dari" name="dari" value="{{ $dari ?? '' }}">
            </div>
            <div class="sl-filter-field">
                <label for="lap-sampai">Sampai tanggal</label>
                <input type="date" id="lap-sampai" name="sampai" value="{{ $sampai ?? '' }}">
            </div>
            <div class="sl-aksi">
                <button type="submit" class="sl-btn sm">Terapkan</button>
                @if ($dari || $sampai)
                    <a href="{{ route('laporan') }}" class="sl-btn garis sm">Reset</a>
                @endif
            </div>
            <div class="sl-filter-presets">
                <a href="{{ route('laporan', ['dari' => now()->subDays(6)->toDateString(), 'sampai' => now()->toDateString()]) }}" class="sl-btn garis sm">7 Hari</a>
                <a href="{{ route('laporan', ['dari' => now()->startOfMonth()->toDateString(), 'sampai' => now()->toDateString()]) }}" class="sl-btn garis sm">Bulan Ini</a>
                <a href="{{ route('laporan') }}" class="sl-btn garis sm">Semua</a>
            </div>
        </form>
    </section>

    {{-- Ringkasan Laporan --}}
    <div class="sl-stats cols-4">
        <div class="op-card st" style="--d:1">
            <div class="l">Total Dihasilkan<span class="ic g"><svg class="i"><use href="#plus"/></svg></span></div>
            <div class="v"><span class="num">{{ $fmtAngka($total['dihasilkan']) }}</span><em>{{ $satuan }}</em></div>
            <small>{{ $periode }}</small>
        </div>
        <div class="op-card st" style="--d:2">
            <div class="l">Total Terjual<span class="ic a"><svg class="i"><use href="#up"/></svg></span></div>
            <div class="v"><span class="num">{{ $fmtAngka($total['terjual']) }}</span><em>{{ $satuan }}</em></div>
            <small>Tersalurkan ke mitra pembeli</small>
        </div>
        <div class="op-card st" style="--d:3">
            <div class="l">Stok Saat Ini<span class="ic g"><svg class="i"><use href="#box"/></svg></span></div>
            <div class="v"><span class="num">{{ $fmtAngka($total['jumlah']) }}</span><em>{{ $satuan }}</em></div>
            <small>Sisa stok tersedia di gudang</small>
        </div>
        <div class="op-card st" style="--d:4">
            <div class="l">Total Pendapatan<span class="ic a"><svg class="i"><use href="#bar"/></svg></span></div>
            <div class="v"><span class="num rp">{{ $rp($total['pendapatan']) }}</span></div>
            <small>{{ $transaksi->count() }} transaksi terbaru ditampilkan</small>
        </div>
    </div>

    {{-- Rekap per Jenis Limbah --}}
    <section class="op-card sl-card" style="--d:5">
        <div class="sl-head">
            <h2>Rekap per Jenis Limbah · {{ $periode }}</h2>
        </div>

        <div class="tw" tabindex="0" role="region" aria-label="Tabel laporan limbah">
            <table>
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Jenis Limbah</th>
                        <th scope="col">Dihasilkan ({{ $satuan }})</th>
                        <th scope="col">Terjual ({{ $satuan }})</th>
                        <th scope="col">Stok Saat Ini ({{ $satuan }})</th>
                        <th scope="col">Rata-rata Harga/Ton</th>
                        <th scope="col">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarLaporan as $s)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $s['nama'] }}</strong></td>
                            <td>{{ $fmtAngka($s['dihasilkan']) }}</td>
                            <td>{{ $fmtAngka($s['terjual']) }}</td>
                            <td>{{ $fmtAngka($s['jumlah']) }}</td>
                            <td>{{ $rp($s['rata_harga']) }}</td>
                            <td>{{ $rp($s['pendapatan']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="sl-empty">Belum ada data laporan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th scope="row" colspan="2">Total</th>
                        <td>{{ $fmtAngka($total['dihasilkan']) }}</td>
                        <td>{{ $fmtAngka($total['terjual']) }}</td>
                        <td>{{ $fmtAngka($total['jumlah']) }}</td>
                        <td>-</td>
                        <td>{{ $rp($total['pendapatan']) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    {{-- Ringkasan Pembeli & Riwayat Transaksi --}}
    <div class="sl-split">
        <section class="op-card sl-card compact" style="--d:6">
            <div class="sl-head">
                <h2>Ringkasan per Pembeli</h2>
                <small>{{ $ringkasanPembeli->count() }} mitra bertransaksi</small>
            </div>
            <div class="tw" tabindex="0" role="region" aria-label="Ringkasan penjualan per pembeli">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Pembeli</th>
                            <th scope="col">Transaksi</th>
                            <th scope="col">Volume</th>
                            <th scope="col">Total Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ringkasanPembeli as $pb)
                            <tr>
                                <td><strong>{{ $pb['nama'] }}</strong></td>
                                <td>{{ $pb['transaksi'] }}×</td>
                                <td>{{ $fmtAngka($pb['ton']) }} {{ $satuan }}</td>
                                <td>{{ $rp($pb['pendapatan']) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="sl-empty">Belum ada penjualan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="op-card sl-card compact" style="--d:7">
            <div class="sl-head">
                <h2>Riwayat Penjualan</h2>
                <small>15 transaksi terakhir</small>
            </div>
            <div class="tw" tabindex="0" role="region" aria-label="Riwayat transaksi penjualan">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Jenis</th>
                            <th scope="col">Ton</th>
                            <th scope="col">Total</th>
                            <th scope="col">Pembeli</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksi as $tr)
                            <tr>
                                <td>{{ $tr->tanggal?->format('d/m/Y') ?? '-' }}</td>
                                <td>{{ $tr->jenisLimbah->nama ?? '-' }}</td>
                                <td>{{ $fmtAngka($tr->jumlah) }}</td>
                                <td>{{ $rp($tr->jumlah * $tr->harga_per_ton) }}</td>
                                <td>{{ $tr->pembeli->nama ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="sl-empty">Belum ada transaksi penjualan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('template/js/manajer.js') }}" defer></script>
@endpush
