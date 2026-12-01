@extends('layouts.silisa')

@section('title', 'Pembeli · SiLiSa')
@section('trail', 'Pembeli')

@section('content')
@php
    // Data contoh. Di langkah database diambil dari tabel pembeli.
    $pembeli = [
        ['nama' => 'CV Kompos Riau',     'kontak' => '0812-0000-1111'],
        ['nama' => 'Tani Makmur',        'kontak' => '0813-0000-2222'],
        ['nama' => 'PT Energi Biomassa', 'kontak' => '0821-0000-3333'],
    ];

    // Riwayat penjualan contoh (sama dengan halaman Penjualan keluar).
    $penjualan = [
        ['tgl' => '2026-11-11', 'jenis' => 'Serat',         'pembeli' => 'PT Energi Biomassa', 'ton' => 100, 'harga' => 250000],
        ['tgl' => '2026-11-10', 'jenis' => 'Cangkang',      'pembeli' => 'PT Energi Biomassa', 'ton' => 40,  'harga' => 600000],
        ['tgl' => '2026-11-11', 'jenis' => 'Tandan kosong', 'pembeli' => 'Tani Makmur',        'ton' => 60,  'harga' => 150000],
        ['tgl' => '2026-11-09', 'jenis' => 'Tandan kosong', 'pembeli' => 'CV Kompos Riau',     'ton' => 60,  'harga' => 150000],
    ];

    $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
    $inisial = fn ($nama) => collect(explode(' ', $nama))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $tgl = fn ($t) => \Carbon\Carbon::parse($t)->format('d M');
    $warna = ['#c48a52', '#e07b2a', '#e2b24f', '#8c6a56', '#a3836b'];

    $jual = collect($penjualan);

    $data = collect($pembeli)->map(function ($p) use ($jual) {
        $t = $jual->where('pembeli', $p['nama']);
        $p['ton'] = $t->sum('ton');
        $p['nilai'] = $t->sum(fn ($x) => $x['ton'] * $x['harga']);
        $p['transaksi'] = $t->count();
        $p['terakhir'] = optional($t->sortByDesc('tgl')->first())['tgl'] ?? null;
        $p['favorit'] = $t->groupBy('jenis')->map(fn ($g) => $g->sum('ton'))->sortDesc()->keys()->first();
        return $p;
    });

    $peringkat = $data->sortByDesc('ton')->values();
    $totalTon = $data->sum('ton');
    $totalNilai = $data->sum('nilai');
    $terbaru = $jual->sortByDesc('tgl')->take(4)->values();
@endphp

<style>
    .byr-avatar { width: 38px; height: 38px; flex: none; border-radius: 50%; display: grid; place-items: center; font-weight: 700; font-size: .85rem; color: #fff; background: var(--w, #c48a52); }
    .byr-rank { display: grid; gap: 18px; margin-top: 18px; }
    .byr-rank .baris { display: grid; grid-template-columns: 38px 1fr auto; gap: 14px; align-items: center; }
    .byr-rank .info { min-width: 0; }
    .byr-rank .info b { display: block; font-weight: 600; }
    .byr-rank .info small { opacity: .7; }
    .byr-track { height: 8px; border-radius: 99px; background: rgba(140, 106, 86, .18); overflow: hidden; margin-top: 8px; }
    .byr-fill { display: block; height: 100%; border-radius: 99px; background: var(--w, #c48a52); }
    .byr-rank .nilai { text-align: right; font-weight: 600; white-space: nowrap; }
    .byr-rank .nilai small { display: block; font-weight: 400; opacity: .7; }
    .byr-nama { display: flex; align-items: center; gap: 12px; }
    .byr-tag { background: rgba(224, 123, 42, .14); color: #a85a14; }
</style>

<div class="hd">
    <div class="eb">Operator</div>
    <h1>Data pembeli</h1>
    <p>Daftar pembeli limbah beserta total pembelian dan nilai transaksinya, dihitung otomatis dari riwayat penjualan.</p>
</div>

<div class="grid">
    <div class="op-card st" style="--d:1">
        <div class="l">Jumlah pembeli<span class="ic a"><svg class="i"><use href="#hex"/></svg></span></div>
        <div class="v"><span class="num" data-count="{{ $data->count() }}" data-dec="0">{{ $data->count() }}</span><em>pembeli</em></div>
        <small>Terdaftar di sistem</small>
    </div>
    <div class="op-card st" style="--d:2">
        <div class="l">Total dibeli<span class="ic g"><svg class="i"><use href="#bar"/></svg></span></div>
        <div class="v"><span class="num" data-count="{{ $totalTon }}" data-dec="0">{{ $totalTon }}</span><em>ton</em></div>
        <small>Dari {{ $jual->count() }} transaksi penjualan</small>
    </div>
    <div class="op-card st" style="--d:3">
        <div class="l">Nilai transaksi<span class="ic r"><svg class="i"><use href="#al"/></svg></span></div>
        <div class="v"><span class="num" data-count="{{ round($totalNilai / 1000000, 1) }}">{{ rtrim(rtrim(number_format($totalNilai / 1000000, 1, ',', '.'), '0'), ',') }}</span><em>juta rupiah</em></div>
        <small>Total semua penjualan</small>
    </div>

    <section class="op-card fm" style="--d:4">
        <h2>Peringkat pembeli</h2>
        <p class="sub">Berdasarkan total ton yang dibeli.</p>
        <div class="byr-rank">
            @foreach ($peringkat as $i => $p)
                @php $porsi = $totalTon > 0 ? round($p['ton'] / $totalTon * 100) : 0; @endphp
                <div class="baris">
                    <span class="byr-avatar" style="--w: {{ $warna[$i % count($warna)] }}">{{ $inisial($p['nama']) }}</span>
                    <div class="info">
                        <b>{{ $p['nama'] }}</b>
                        <small>{{ $p['ton'] }} ton · {{ $porsi }}% dari total</small>
                        <div class="byr-track" role="img" aria-label="{{ $porsi }} persen dari total pembelian">
                            <span class="byr-fill" style="width: {{ $porsi }}%; --w: {{ $warna[$i % count($warna)] }}"></span>
                        </div>
                    </div>
                    <div class="nilai">{{ $rp($p['nilai']) }}<small>{{ $p['transaksi'] }} transaksi</small></div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="op-card hs" style="--d:5">
        <h2>Transaksi terakhir</h2>
        <p class="sub">Penjualan terbaru ke pembeli.</p>
        <ul class="hl">
            @forelse ($terbaru as $t)
                @php $idx = $peringkat->search(fn ($p) => $p['nama'] === $t['pembeli']); @endphp
                <li>
                    <span class="dot" style="background:{{ $warna[($idx === false ? 0 : $idx) % count($warna)] }}"></span>
                    <div class="n"><b>{{ $t['pembeli'] }}</b><small>{{ $t['jenis'] }} · {{ $tgl($t['tgl']) }}</small></div>
                    <span class="q">{{ $t['ton'] }} ton</span>
                </li>
            @empty
                <li><div class="n"><small>Belum ada transaksi.</small></div></li>
            @endforelse
        </ul>
    </section>

    <section class="op-card wd" style="--d:6">
        <div class="hh"><h2>Daftar pembeli</h2><p class="sub" style="margin:0">Kontak dan riwayat pembelian tiap pembeli.</p></div>
        <div class="tw" tabindex="0" role="region" aria-label="Data pembeli">
            <table>
                <thead>
                    <tr>
                        <th scope="col">NAMA</th>
                        <th scope="col">KONTAK</th>
                        <th scope="col">TOTAL BELI (TON)</th>
                        <th scope="col">NILAI TRANSAKSI</th>
                        <th scope="col">TERAKHIR BELI</th>
                        <th scope="col">PALING SERING</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $i => $p)
                        <tr>
                            <td>
                                <div class="byr-nama">
                                    <span class="byr-avatar" style="--w: {{ $warna[$peringkat->search(fn ($x) => $x['nama'] === $p['nama']) % count($warna)] }}">{{ $inisial($p['nama']) }}</span>
                                    {{ $p['nama'] }}
                                </div>
                            </td>
                            <td>{{ $p['kontak'] }}</td>
                            <td><strong>{{ $p['ton'] }}</strong></td>
                            <td>{{ $rp($p['nilai']) }}</td>
                            <td>{{ $p['terakhir'] ? $tgl($p['terakhir']) : '-' }}</td>
                            <td>@if ($p['favorit'])<span class="pill byr-tag">{{ $p['favorit'] }}</span>@else - @endif</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="op-card wd" style="--d:7;padding:30px">
        <h2>Tambah pembeli</h2>
        <p class="sub">Isi nama dan kontak pembeli baru, lalu simpan.</p>
        <form>
            <div class="op-row">
                <div>
                    <label for="nama-pembeli">Nama</label>
                    <input type="text" id="nama-pembeli" placeholder="Contoh: CV Sawit Jaya">
                </div>
                <div>
                    <label for="kontak-pembeli">Kontak</label>
                    <input type="text" id="kontak-pembeli" placeholder="0812-0000-0000">
                </div>
            </div>
            <button type="button" class="op-btn">Simpan pembeli <svg class="i"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
        </form>
    </section>
</div>
@endsection