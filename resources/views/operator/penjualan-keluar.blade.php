@extends('layouts.silisa')

@section('title', 'Penjualan keluar · SiLiSa')
@section('trail', 'Penjualan keluar')

@section('content')
@php
    // Data contoh. Di langkah berikutnya diganti data dari database.
    $jenisLimbah = ['Tandan kosong', 'Cangkang', 'Serat', 'Abu boiler'];
    $pembeli = ['CV Kompos Riau', 'PT Energi Biomassa', 'Tani Makmur'];
    $riwayat = [
        ['tanggal' => '11 Nov', 'jenis' => 'Serat',         'ton' => 100, 'harga' => 250000, 'pembeli' => 'PT Energi Biomassa'],
        ['tanggal' => '10 Nov', 'jenis' => 'Cangkang',      'ton' => 40,  'harga' => 600000, 'pembeli' => 'PT Energi Biomassa'],
        ['tanggal' => '11 Nov', 'jenis' => 'Tandan kosong', 'ton' => 60,  'harga' => 150000, 'pembeli' => 'Tani Makmur'],
        ['tanggal' => '09 Nov', 'jenis' => 'Tandan kosong', 'ton' => 60,  'harga' => 150000, 'pembeli' => 'CV Kompos Riau'],
    ];
    $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
@endphp

<div class="hd">
    <div class="eb">Operator</div>
    <h1>Penjualan keluar</h1>
    <p>Catat limbah yang dijual ke pembeli. Total dihitung otomatis dari jumlah dan harga per ton.</p>
</div>

<div class="grid">
    <section class="op-card fm" style="--d:1;grid-column:1/-1">
        <h2>Catat penjualan</h2>
        <p class="sub">Isi data penjualan, lalu simpan.</p>
        <form>
            <div class="op-row">
                <div>
                    <label for="tgl-jual">Tanggal</label>
                    <input type="date" id="tgl-jual" value="2026-11-12">
                </div>
                <div>
                    <label for="jenis-jual">Jenis limbah</label>
                    <select id="jenis-jual">
                        @foreach ($jenisLimbah as $j)
                            <option>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="op-row">
                <div>
                    <label for="jumlah-jual">Jumlah (ton)</label>
                    <input type="number" id="jumlah-jual" step="0.1" min="0" placeholder="0,0">
                </div>
                <div>
                    <label for="harga-jual">Harga per ton (Rp)</label>
                    <input type="number" id="harga-jual" value="150000" min="0">
                </div>
            </div>
            <label for="pembeli-jual">Pembeli</label>
            <select id="pembeli-jual">
                @foreach ($pembeli as $p)
                    <option>{{ $p }}</option>
                @endforeach
            </select>
            <button type="button" class="op-btn">Simpan penjualan <svg class="i"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
        </form>
    </section>

    <section class="op-card wd" style="--d:2">
        <div class="hh"><h2>Riwayat penjualan</h2><p class="sub" style="margin:0">Penjualan terbaru ke pembeli.</p></div>
        <div class="tw" tabindex="0" role="region" aria-label="Riwayat penjualan">
            <table>
                <thead>
                    <tr>
                        <th scope="col">TANGGAL</th>
                        <th scope="col">JENIS</th>
                        <th scope="col">TON</th>
                        <th scope="col">HARGA/TON</th>
                        <th scope="col">TOTAL</th>
                        <th scope="col">PEMBELI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayat as $r)
                        <tr>
                            <td>{{ $r['tanggal'] }}</td>
                            <td>{{ $r['jenis'] }}</td>
                            <td>{{ $r['ton'] }}</td>
                            <td>{{ $rp($r['harga']) }}</td>
                            <td>{{ $rp($r['ton'] * $r['harga']) }}</td>
                            <td>{{ $r['pembeli'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection