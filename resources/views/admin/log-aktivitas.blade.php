@extends('layouts.silisa')

@section('title', 'Log Aktivitas · SiLiSa')
@section('trail', 'Log Aktivitas')

@section('content')
<style>
    .la-filter { display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end; padding:22px 30px; border-bottom:1px solid var(--line); }
    .la-field { flex:1 1 180px; min-width:0; }
    .la-field.cari { flex:2 1 240px; }
    .la-filter label { margin-bottom:6px; font-size:13px; }
    .la-filter input, .la-filter select { padding:10px 14px; margin:0; font-size:14px; border-radius:12px; }
    .la-actions { display:flex; gap:8px; align-items:center; flex:none; }
    .la-btn { display:inline-flex; align-items:center; justify-content:center; padding:10px 18px; border:0; border-radius:12px; background:#3d2413; color:#fff; font:inherit; font-size:14px; font-weight:600; cursor:pointer; text-decoration:none; }
    .la-btn:hover { opacity:.92; color:#fff; }
    .la-reset { background:transparent; color:var(--ink); border:1px solid var(--line); }
    .la-reset:hover { background:var(--soft); color:var(--ink); }
</style>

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
                        <td>{{ $l->created_at->format('d/m/Y H:i') }}</td>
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
    <div style="padding:18px 30px">{{ $log->links() }}</div>
</section>
@endsection
