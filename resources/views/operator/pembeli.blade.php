@extends('layouts.silisa')

@section('title', 'Pembeli · SiLiSa')
@section('trail', 'Pembeli')

@section('content')
@php
    // $pembeli dan $penjualan datang dari PembeliController (tabel pembeli & penjualan).
    $penjualan = $penjualan ?? [];

    $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
    $inisial = fn ($nama) => collect(explode(' ', $nama))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $tgl = fn ($t) => \Carbon\Carbon::parse($t)->format('d M');
    $warna = ['#c48a52', '#e07b2a', '#e2b24f', '#8c6a56', '#a3836b'];

    $jual = collect($penjualan);

    $data = collect($pembeli)->map(function ($p) use ($jual) {
        $t = isset($p['id'])
            ? $jual->where('pembeli_id', $p['id'])
            : $jual->where('pembeli', $p['nama']);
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
    $terbaru = $jual->sortByDesc(fn ($x) => ($x['tgl'] ?? '') . '-' . str_pad((string) ($x['id'] ?? 0), 10, '0', STR_PAD_LEFT))->take(4)->values();
@endphp

@if (session('sukses'))
    <div class="op-alert ok" role="status">{{ session('sukses') }}</div>
@endif
@if (session('gagal'))
    <div class="op-alert bad" role="alert">{{ session('gagal') }}</div>
@endif
@if ($errors->getBag('editPembeli')->any())
    <div class="op-alert bad" role="alert">{{ $errors->getBag('editPembeli')->first() }}</div>
@endif

<div class="hd hd-aksi">
    <div class="teks">
        <div class="eb">Operator</div>
        <h1>Data pembeli</h1>
        <p>Daftar pembeli limbah beserta total pembelian dan nilai transaksinya, dihitung otomatis dari riwayat penjualan.</p>
    </div>
    <button type="button" class="op-btn" data-modal-buka="modalPembeli" aria-haspopup="dialog">
        <svg class="i" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg> Tambah pembeli
    </button>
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

    <section class="op-card wd full" style="--d:6">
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
                        <th scope="col">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $p)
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
                            <td>
                                <div class="op-aksi">
                                    <button type="button"
                                            class="op-act"
                                            data-modal-buka="modalEditPembeli"
                                            data-action="{{ route('pembeli.update', $p['id']) }}"
                                            data-nama="{{ $p['nama'] }}"
                                            data-kontak="{{ $p['raw_kontak'] ?? '' }}"><svg class="i"><use href="#ed"/></svg> Edit</button>
                                    <form method="POST" action="{{ route('pembeli.destroy', $p['id']) }}"
                                          onsubmit="return confirm('Hapus pembeli {{ $p['nama'] }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="op-act del"><svg class="i"><use href="#tr"/></svg> Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;padding:24px">Belum ada pembeli. Klik "Tambah pembeli" untuk menambahkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- Modal tambah pembeli. Esc, klik area gelap, atau tombol X menutupnya (lihat operator.js).
     Terbuka otomatis lagi bila server mengembalikan galat validasi. --}}
<dialog id="modalPembeli" class="op-card op-modal" aria-labelledby="judulPembeli" @if ($errors->any()) data-buka @endif>
    <div class="op-modal-body">
        <button type="button" class="op-modal-x" data-modal-tutup aria-label="Tutup">
            <svg class="i" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
        <h2 id="judulPembeli">Tambah pembeli</h2>
        <p class="sub">Isi nama dan kontak pembeli baru, lalu simpan.</p>

        <form id="fPembeli" method="POST" action="{{ route('pembeli.store') }}">
            @csrf
            <div class="op-row">
                <div>
                    <label for="nama-pembeli">Nama</label>
                    <input type="text" id="nama-pembeli" name="nama" value="{{ old('nama') }}" placeholder="Contoh: CV Sawit Jaya" autocomplete="off">
                    @error('nama')<p class="op-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="kontak-pembeli">Kontak</label>
                    <input type="text" id="kontak-pembeli" name="kontak" value="{{ old('kontak') }}" placeholder="0812-0000-0000" inputmode="tel" autocomplete="off">
                    @error('kontak')<p class="op-error">{{ $message }}</p>@enderror
                </div>
            </div>
            <button type="submit" class="op-btn">Simpan pembeli <svg class="i"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
        </form>
    </div>
<dialog id="modalEditPembeli" class="op-card op-modal" aria-labelledby="judulEditPembeli">
    <div class="op-modal-body">
        <button type="button" class="op-modal-x" data-modal-tutup aria-label="Tutup">
            <svg class="i" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
        <h2 id="judulEditPembeli">Edit pembeli</h2>
        <p class="sub">Perbarui nama atau kontak pembeli, lalu simpan.</p>

        <form method="POST" action="#">
            @csrf
            @method('PUT')
            <div class="op-modal-fields">
                <div>
                    <label for="edit-nama-pembeli">Nama</label>
                    <input type="text" id="edit-nama-pembeli" name="nama" data-field="nama" required>
                </div>
                <div>
                    <label for="edit-kontak-pembeli">Kontak</label>
                    <input type="text" id="edit-kontak-pembeli" name="kontak" data-field="kontak" inputmode="tel">
                </div>
            </div>
            <button type="submit" class="op-btn">Simpan perubahan <svg class="i"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
        </form>
    </div>
</dialog>
@endsection