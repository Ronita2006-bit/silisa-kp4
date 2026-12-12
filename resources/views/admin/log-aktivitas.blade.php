@extends('layouts.silisa')

@section('title', 'Log Aktivitas · SiLiSa')
@section('trail', 'Log Aktivitas')

@push('styles')
<link rel="stylesheet" href="{{ asset('template/css/admin.css') }}">
@endpush

@section('content')
<div class="hd">
    <span class="eb">Audit Trail</span>
    <h1>Log Aktivitas</h1>
    <p>Riwayat aktivitas pengguna di sistem.</p>
</div>

<section class="op-card wd" style="position:relative;z-index:2;grid-column:auto">
    <form class="la-filter" method="GET" action="{{ route('admin.log-aktivitas.index') }}">
        <div class="la-field cari">
            <label for="la-q">Cari aktivitas / pengguna</label>
            <input type="text" id="la-q" name="q" value="{{ $q ?? '' }}" placeholder="Contoh: login, limbah, admin...">
        </div>
        <div class="la-field">
            <label for="la-peran">Peran</label>
            <select id="la-peran" name="peran">
                <option value="">Semua peran</option>
                @foreach (['admin', 'manajer', 'operator'] as $p)
                    <option value="{{ $p }}" @selected(($peran ?? '') === $p)>{{ ucfirst($p) }}</option>
                @endforeach
            </select>
        </div>
        <div class="la-field">
            <label for="la-tgl">Tanggal</label>
            <input type="date" id="la-tgl" name="tanggal" value="{{ $tanggal ?? '' }}">
        </div>
        <div class="la-actions">
            <button class="la-btn" type="submit">Filter</button>
            @if (($q ?? '') !== '' || ($peran ?? '') !== '' || ($tanggal ?? '') !== '')
                <a class="la-btn la-reset" href="{{ route('admin.log-aktivitas.index') }}">Reset</a>
            @endif
        </div>
    </form>

    <div class="tw" tabindex="0" role="region" aria-label="Daftar log aktivitas">
        <table>
            <thead>
                <tr>
                    <th scope="col">Waktu</th>
                    <th scope="col">Pengguna</th>
                    <th scope="col">Peran</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($log as $l)
                    <tr>
                        <td>{{ $l->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td>
                        <td>{{ $l->user->name ?? 'Sistem' }}</td>
                        <td>{{ ucfirst($l->user->peran ?? '-') }}</td>
                        <td>{{ $l->aksi }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada aktivitas tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($log->hasPages())
        @php $log->withQueryString(); @endphp
        <div class="la-pg">
            <p class="pg-info">Menampilkan {{ $log->firstItem() }}–{{ $log->lastItem() }} dari {{ $log->total() }} data</p>
            <ul class="pg-list">
                @if ($log->onFirstPage())
                    <li class="disabled"><span>‹</span></li>
                @else
                    <li><a href="{{ $log->previousPageUrl() }}">‹</a></li>
                @endif

                @foreach ($log->getUrlRange(1, $log->lastPage()) as $page => $url)
                    @if ($page == $log->currentPage())
                        <li class="active"><span>{{ $page }}</span></li>
                    @else
                        <li><a href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                @endforeach

                @if ($log->hasMorePages())
                    <li><a href="{{ $log->nextPageUrl() }}">›</a></li>
                @else
                    <li class="disabled"><span>›</span></li>
                @endif
            </ul>
        </div>
    @endif
</section>
@endsection