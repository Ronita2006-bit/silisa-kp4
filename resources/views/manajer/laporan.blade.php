@extends('layouts.silisa')

@section('title', 'Laporan · SiLiSa')
@section('trail', 'Laporan')

@section('content')
<style>
.mj{--c-card:#fffdf9;--c-line:#eadfce;--c-text:#2a1a0e;--c-muted:#7a6350;--c-hijau:#1f5c45;--c-total:#f3ebdf;color:var(--c-text)}
:root[data-theme="dark"] .mj{--c-card:#2a1e15;--c-line:#443527;--c-text:#f4ebe0;--c-muted:#b9a58f;--c-hijau:#6fcf9f;--c-total:#3a2c20}
.mj h1{font-family:'Fraunces',serif;font-size:2rem;margin:.25rem 0 1.2rem}
.mj .eyebrow{font-size:.72rem;letter-spacing:.12em;font-weight:700;color:var(--c-muted);margin:0}
.mj .ringkas{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:.8rem;margin-bottom:1rem}
.mj .kartu{background:var(--c-card);border:1px solid var(--c-line);border-radius:14px;padding:.9rem 1.1rem}
.mj .kartu small{display:block;color:var(--c-muted);font-size:.78rem}
.mj .kartu b{font-size:1.4rem}
.mj .panel{background:var(--c-card);border:1px solid var(--c-line);border-radius:14px;overflow:hidden}
.mj .panel h2{font-size:1.15rem;margin:0;padding:1.1rem 1.1rem .4rem}
.mj .gulir{overflow-x:auto}
.mj table{width:100%;border-collapse:collapse;min-width:640px}
.mj th{text-align:left;font-size:.72rem;letter-spacing:.08em;text-transform:uppercase;color:var(--c-muted);padding:.85rem 1.1rem;border-bottom:1px solid var(--c-line)}
.mj td{padding:.85rem 1.1rem;border-bottom:1px solid var(--c-line);font-size:.92rem}
.mj tfoot th,.mj tfoot td{background:var(--c-total);font-weight:700;border-bottom:0;text-transform:none;letter-spacing:0;font-size:.92rem;color:var(--c-text)}
.mj .aksi{display:flex;gap:.6rem;padding:1rem 1.1rem}
.mj .btn{font:inherit;font-weight:700;padding:.6rem 1.2rem;border-radius:10px;cursor:pointer;text-decoration:none;border:1.5px solid var(--c-hijau)}
.mj .btn.isi{background:var(--c-hijau);color:#fff}
:root[data-theme="dark"] .mj .btn.isi{color:#10261c}
.mj .btn.garis{background:transparent;color:var(--c-hijau)}
@media print{aside,.top,.deco,.mj .aksi{display:none!important}main{margin:0!important;padding:0!important}}
</style>

<div class="mj">
    <p class="eyebrow">SILISA</p>
    <h1>Laporan</h1>

    <div class="ringkas">
        <div class="kartu"><small>Total dihasilkan</small><b>{{ number_format($total['dihasilkan'], 0, ',', '.') }} ton</b></div>
        <div class="kartu"><small>Total terjual</small><b>{{ number_format($total['terjual'], 0, ',', '.') }} ton</b></div>
        <div class="kartu"><small>Stok saat ini</small><b>{{ number_format($total['jumlah'], 0, ',', '.') }} ton</b></div>
        <div class="kartu"><small>Pendapatan</small><b>Rp {{ number_format($total['pendapatan'], 0, ',', '.') }}</b></div>
    </div>

    <section class="panel">
        <h2>Rekap {{ $periode }}</h2>

        <div class="gulir" tabindex="0" role="region" aria-label="Tabel laporan limbah">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Jenis</th>
                        <th scope="col">Dihasilkan (ton)</th>
                        <th scope="col">Terjual (ton)</th>
                        <th scope="col">Stok (ton)</th>
                        <th scope="col">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($laporan as $s)
                        <tr>
                            <td>{{ $s['nama'] }}</td>
                            <td>{{ number_format($s['dihasilkan'], 0, ',', '.') }}</td>
                            <td>{{ number_format($s['terjual'], 0, ',', '.') }}</td>
                            <td>{{ number_format($s['jumlah'], 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($s['pendapatan'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th scope="row">Total</th>
                        <td>{{ number_format($total['dihasilkan'], 0, ',', '.') }}</td>
                        <td>{{ number_format($total['terjual'], 0, ',', '.') }}</td>
                        <td>{{ number_format($total['jumlah'], 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($total['pendapatan'], 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="aksi">
            <button type="button" class="btn isi" onclick="window.print()">Ekspor PDF</button>
            <a href="{{ route('laporan.excel') }}" class="btn garis">Ekspor Excel</a>
        </div>
    </section>
</div>
@endsection
