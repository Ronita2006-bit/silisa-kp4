@extends('layouts.silisa')

@section('title', 'Dashboard Admin · SiLiSa')
@section('trail', 'Dashboard Admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('template/css/admin.css') }}">
@endpush

@section('content')
<div class="ad">

    {{-- Ringkasan --}}
    <div class="ad-stats">
        <div class="op-card st" style="--d:0">
            <div class="l">Total Pengguna</div>
            <div class="v"><span class="num">{{ $totalAkun }}</span><em>Akun</em></div>
            <small>{{ $akunAktif }} Aktif, {{ $akunNonaktif }} Nonaktif</small>
        </div>
        <div class="op-card st" style="--d:1">
            <div class="l">Jenis Limbah</div>
            <div class="v"><span class="num">{{ $jenisAktif->count() }}</span><em>Kategori</em></div>
            <small>{{ $jenisAktif->pluck('nama')->take(5)->implode(', ') ?: 'Belum ada jenis limbah aktif' }}</small>
        </div>
        <div class="op-card st" style="--d:2">
            <div class="l">Daftar Pembeli</div>
            <div class="v"><span class="num">{{ $totalPembeli }}</span><em>Mitra Terdaftar</em></div>
            <small>Pembeli yang tercatat di sistem</small>
        </div>
        <div class="op-card st" style="--d:3">
            <div class="l">Aktivitas Hari Ini</div>
            <div class="v"><span class="num">{{ $aktivitasHari }}</span><em>Log Transaksi</em></div>
            <small>{{ now()->translatedFormat('d F Y') }}</small>
        </div>
    </div>

    <div class="ad-main">

        {{-- Jenis limbah & harga --}}
        <section class="op-card ad-card" style="--d:4">
            <div class="ad-head">
                <h2>Kelola Jenis Limbah &amp; Harga Standar</h2>
                <a class="ad-btn" href="{{ route('jenis-limbah.create') }}">+ Tambah Jenis Limbah</a>
            </div>
            <div class="tw">
                <table>
                    <thead>
                        <tr><th>No</th><th>Jenis Limbah</th><th>Satuan</th><th>Harga/Kg</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($jenisLimbah as $j)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $j->nama }}</td>
                                <td>{{ $j->satuan }}</td>
                                <td>Rp {{ number_format($j->harga_default ?? 0, 0, ',', '.') }}</td>
                                <td><span class="pill {{ $j->aktif ? 'ok' : 'bad' }}">{{ $j->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td><a class="ad-edit" href="{{ route('jenis-limbah.edit', $j) }}">Edit</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="ad-empty">Belum ada jenis limbah.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="ad-foot"><a href="{{ route('jenis-limbah.index') }}">Lihat semua jenis limbah →</a></div>
        </section>

        {{-- Audit trail --}}
        <section class="op-card ad-card" style="--d:5">
            <div class="ad-head"><h2>Log Aktivitas Terbaru (Audit Trail)</h2></div>
            <div class="tw">
                <table>
                    <thead><tr><th>Time</th><th>Name</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($logTerbaru as $l)
                            <tr>
                                <td>{{ $l->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</td>
                                <td>
                                    {{ $l->user->name ?? 'Sistem' }}
                                    @if ($l->user && $l->user->peran !== 'admin')
                                        ({{ ucfirst($l->user->peran) }})
                                    @endif
                                </td>
                                <td>{{ $l->aksi }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="ad-empty">Belum ada aktivitas tercatat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="ad-foot">
                <a class="ad-btn" href="{{ route('admin.log-aktivitas.index') }}">Lihat Semua Log →</a>
            </div>
        </section>
    </div>

    {{-- Akun perlu review --}}
    <a class="op-card ad-review" style="--d:6" href="{{ route('admin.kelola-akun.index') }}">
        <span class="ic a"><svg class="i"><use href="#usr"/></svg></span>
        <span>
            <b>Akun Perlu Verifikasi / Review</b>
            <small>{{ $akunNonaktif }} akun nonaktif · Kelola Akun</small>
        </span>
        <span class="go">›</span>
    </a>

</div>
@endsection
