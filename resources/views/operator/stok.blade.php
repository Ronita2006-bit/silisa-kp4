@extends('layouts.silisa')

@section('title', 'Stok · SiLiSa')
@section('trail', 'Stok')

@section('content')
@php
    // Data contoh. Di langkah database, "dihasilkan" dan "terjual" dijumlahkan dari catatan.
    $stok = [
        ['jenis' => 'Tandan kosong', 'dihasilkan' => 447, 'terjual' => 120, 'kapasitas' => 400],
        ['jenis' => 'Cangkang',      'dihasilkan' => 138, 'terjual' => 40,  'kapasitas' => 150],
        ['jenis' => 'Serat',         'dihasilkan' => 272, 'terjual' => 100, 'kapasitas' => 200],
        ['jenis' => 'Lumpur',        'dihasilkan' => 100, 'terjual' => 0,   'kapasitas' => 200],
        ['jenis' => 'Abu boiler',    'dihasilkan' => 15,  'terjual' => 0,   'kapasitas' => 30],
    ];
    $batasPenuh = 80; // di atas 80% dianggap "Hampir penuh"

    $warna = ['tandan kosong' => '#c48a52', 'cangkang' => '#e07b2a', 'serat' => '#e2b24f', 'lumpur' => '#a3836b', 'abu boiler' => '#8c6a56'];

    $data = collect($stok)->map(function ($s) use ($batasPenuh) {
        $s['sisa'] = $s['dihasilkan'] - $s['terjual'];
        $s['persen'] = min(100, round($s['sisa'] / $s['kapasitas'] * 100));
        $s['penuh'] = $s['persen'] >= $batasPenuh;
        $s['ruang'] = max(0, $s['kapasitas'] - $s['sisa']);
        return $s;
    });

    $totalStok = $data->sum('sisa');
    $totalTerjual = $data->sum('terjual');
    $perhatian = $data->where('penuh', true);
@endphp

<style>
    .stk-track { height: 8px; border-radius: 99px; background: rgba(140, 106, 86, .18); overflow: hidden; min-width: 120px; }
    .stk-fill { display: block; height: 100%; border-radius: 99px; background: #3f8f5b; }
    .stk-fill.warn { background: #e2a52f; }
    .stk-warn { background: #fbecc8; color: #8a5a00; }
    .stk-komposisi { display: grid; gap: 16px; margin-top: 18px; }
    .stk-komposisi .baris { display: grid; grid-template-columns: 120px 1fr 70px; gap: 12px; align-items: center; font-size: .92rem; }
    .stk-komposisi .baris b { text-align: right; font-weight: 600; }
    .stk-komposisi .stk-fill { background: var(--w, #c48a52); }
</style>

<div class="hd">
    <div class="eb">Operator</div>
    <h1>Stok limbah</h1>
    <p>Stok = total dihasilkan dikurangi total terjual, dihitung otomatis.</p>
</div>

<div class="grid">
    <div class="op-card st" style="--d:1">
        <div class="l">Total stok<span class="ic a"><svg class="i"><use href="#hex"/></svg></span></div>
        <div class="v"><span class="num" data-count="{{ $totalStok }}" data-dec="0">{{ $totalStok }}</span><em>ton</em></div>
        <small>Dari {{ $data->count() }} jenis limbah</small>
    </div>
    <div class="op-card st" style="--d:2">
        <div class="l">Total terjual<span class="ic g"><svg class="i"><use href="#bar"/></svg></span></div>
        <div class="v"><span class="num" data-count="{{ $totalTerjual }}" data-dec="0">{{ $totalTerjual }}</span><em>ton</em></div>
        <small>Sudah keluar ke pembeli</small>
    </div>
    <div class="op-card st" style="--d:3">
        <div class="l">Status stok<span class="ic r"><svg class="i"><use href="#al"/></svg></span></div>
        <div class="v"><span class="num" data-count="{{ $perhatian->count() }}" data-dec="0">{{ $perhatian->count() }}</span><em>hampir penuh</em></div>
        <small>Batas {{ $batasPenuh }}% dari kapasitas</small>
    </div>

    <section class="op-card fm" style="--d:4">
        <h2>Komposisi stok</h2>
        <p class="sub">Porsi tiap jenis dari total stok saat ini.</p>
        <div class="stk-komposisi">
            @foreach ($data as $s)
                @php $porsi = $totalStok > 0 ? round($s['sisa'] / $totalStok * 100) : 0; @endphp
                <div class="baris">
                    <span>{{ $s['jenis'] }}</span>
                    <div class="stk-track" role="img" aria-label="{{ $porsi }} persen dari total stok">
                        <span class="stk-fill" style="width: {{ $porsi }}%; --w: {{ $warna[\Illuminate\Support\Str::lower($s['jenis'])] ?? '#c48a52' }}"></span>
                    </div>
                    <b>{{ $porsi }}%</b>
                </div>
            @endforeach
        </div>
    </section>

    <section class="op-card hs" style="--d:5">
        <h2>Perlu perhatian</h2>
        <p class="sub">Jenis yang hampir penuh.</p>
        <ul class="hl">
            @forelse ($perhatian as $s)
                <li>
                    <span class="dot" style="background:{{ $warna[\Illuminate\Support\Str::lower($s['jenis'])] ?? '#c48a52' }}"></span>
                    <div class="n"><b>{{ $s['jenis'] }}</b><small>Sisa ruang {{ $s['ruang'] }} ton</small></div>
                    <span class="q">{{ $s['persen'] }}%</span>
                </li>
            @empty
                <li><div class="n"><small>Semua stok masih aman.</small></div></li>
            @endforelse
        </ul>
    </section>

    <section class="op-card wd" style="--d:6">
        <div class="hh"><h2>Rincian stok per jenis</h2><p class="sub" style="margin:0">Dihasilkan, terjual, dan kapasitas tiap jenis limbah.</p></div>
        <div class="tw" tabindex="0" role="region" aria-label="Stok limbah">
            <table>
                <thead>
                    <tr>
                        <th scope="col">JENIS</th>
                        <th scope="col">DIHASILKAN</th>
                        <th scope="col">TERJUAL</th>
                        <th scope="col">STOK (TON)</th>
                        <th scope="col">KAPASITAS</th>
                        <th scope="col">STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $s)
                        <tr>
                            <td>{{ $s['jenis'] }}</td>
                            <td>{{ $s['dihasilkan'] }}</td>
                            <td>{{ $s['terjual'] }}</td>
                            <td><strong>{{ $s['sisa'] }}</strong></td>
                            <td>
                                <div class="stk-track" role="img" aria-label="{{ $s['persen'] }} persen dari kapasitas">
                                    <span class="stk-fill {{ $s['penuh'] ? 'warn' : '' }}" style="width: {{ $s['persen'] }}%"></span>
                                </div>
                            </td>
                            <td>
                                <span class="pill {{ $s['penuh'] ? 'stk-warn' : 'ok' }}">{{ $s['penuh'] ? 'Hampir penuh' : 'Aman' }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection