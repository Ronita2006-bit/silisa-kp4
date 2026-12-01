@extends('layouts.silisa')

@section('title', 'Stok · SiLiSa')
@section('trail', 'Stok')

@section('content')
<style>
.mj{--c-card:#fffdf9;--c-line:#eadfce;--c-text:#2a1a0e;--c-muted:#7a6350;--c-track:#e3e8e2;--c-hijau:#1f5c45;--c-kuning:#d9a400;--c-merah:#d6453a;--c-bg-hijau:#dcebe3;--c-bg-kuning:#f6e7b8;--c-bg-merah:#f7d9d5;color:var(--c-text)}
:root[data-theme="dark"] .mj{--c-card:#2a1e15;--c-line:#443527;--c-text:#f4ebe0;--c-muted:#b9a58f;--c-track:#443a30;--c-hijau:#6fcf9f;--c-kuning:#f0c040;--c-merah:#f07a70;--c-bg-hijau:#1d3a2d;--c-bg-kuning:#4a3d12;--c-bg-merah:#4a1f1b}
.mj h1{font-family:'Fraunces',serif;font-size:2rem;margin:.25rem 0 .4rem}
.mj .eyebrow{font-size:.72rem;letter-spacing:.12em;font-weight:700;color:var(--c-muted);margin:0}
.mj .sub{color:var(--c-muted);margin:0 0 1.2rem}
.mj .ringkas{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:.8rem;margin-bottom:1rem}
.mj .kartu{background:var(--c-card);border:1px solid var(--c-line);border-radius:14px;padding:.9rem 1.1rem}
.mj .kartu small{display:block;color:var(--c-muted);font-size:.78rem}
.mj .kartu b{font-size:1.5rem}
.mj .panel{background:var(--c-card);border:1px solid var(--c-line);border-radius:14px;overflow:hidden}
.mj .gulir{overflow-x:auto}
.mj table{width:100%;border-collapse:collapse;min-width:720px}
.mj th{text-align:left;font-size:.72rem;letter-spacing:.08em;text-transform:uppercase;color:var(--c-muted);padding:.85rem 1.1rem;border-bottom:1px solid var(--c-line)}
.mj td{padding:.9rem 1.1rem;border-bottom:1px solid var(--c-line);font-size:.92rem}
.mj tr:last-child td{border-bottom:0}
.mj .meter{width:170px;height:8px;border-radius:99px;background:var(--c-track);overflow:hidden}
.mj .meter span{display:block;height:100%;border-radius:99px}
.mj .note{font-size:.78rem;color:var(--c-muted);margin-top:.3rem}
.mj .badge{display:inline-block;padding:.25rem .75rem;border-radius:99px;font-size:.8rem;font-weight:700}
.mj .t-hijau .meter span{background:var(--c-hijau)} .mj .badge.t-hijau{background:var(--c-bg-hijau);color:var(--c-hijau)}
.mj .t-kuning .meter span{background:var(--c-kuning)} .mj .badge.t-kuning{background:var(--c-bg-kuning);color:var(--c-text)}
.mj .t-merah .meter span{background:var(--c-merah)} .mj .badge.t-merah{background:var(--c-bg-merah);color:var(--c-merah)}
</style>

@php
    $totalStok  = $stok->sum('jumlah');
    $perhatian  = $stok->filter(fn ($s) => $s['persen'] >= 75)->count();
    $tingkat    = fn ($p) => $p >= 85 ? 't-merah' : ($p >= 75 ? 't-kuning' : 't-hijau');
@endphp

<div class="mj">
    <p class="eyebrow">SILISA</p>
    <h1>Stok limbah</h1>
    <p class="sub">Stok = total dihasilkan dikurangi total terjual, dihitung otomatis.</p>

    <div class="ringkas">
        <div class="kartu"><small>Total stok</small><b>{{ number_format($totalStok, 0, ',', '.') }} ton</b></div>
        <div class="kartu"><small>Jenis limbah</small><b>{{ $stok->count() }}</b></div>
        <div class="kartu"><small>Perlu perhatian (≥ 75% kapasitas)</small><b>{{ $perhatian }}</b></div>
    </div>

    <section class="panel">
        <div class="gulir" tabindex="0" role="region" aria-label="Tabel stok limbah">
            <table>
                <caption class="sr-only" style="position:absolute;left:-9999px">Stok limbah per jenis</caption>
                <thead>
                    <tr>
                        <th scope="col">Jenis</th>
                        <th scope="col">Dihasilkan</th>
                        <th scope="col">Terjual</th>
                        <th scope="col">Stok (ton)</th>
                        <th scope="col">Kapasitas</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($stok as $s)
                        @php $t = $tingkat($s['persen']); @endphp
                        <tr>
                            <td>{{ $s['nama'] }}</td>
                            <td>{{ number_format($s['dihasilkan'], 0, ',', '.') }}</td>
                            <td>{{ number_format($s['terjual'], 0, ',', '.') }}</td>
                            <td><strong>{{ number_format($s['jumlah'], 0, ',', '.') }}</strong></td>
                            <td class="{{ $t }}">
                                <div class="meter" role="img" aria-label="{{ $s['persen'] }}% dari kapasitas {{ $s['kapasitas'] }} ton">
                                    <span style="width: {{ min($s['persen'], 100) }}%"></span>
                                </div>
                                <div class="note">{{ $s['persen'] }}% dari {{ $s['kapasitas'] }} ton</div>
                            </td>
                            <td><span class="badge {{ $t }}">{{ $s['status'] }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
