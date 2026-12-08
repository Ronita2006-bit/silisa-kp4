@extends('layouts.silisa')

@section('title', 'Log Aktivitas · SiLiSa')
@section('trail', 'Log Aktivitas')

@section('content')
<div class="hd">
    <span class="eb">Audit Trail</span>
    <h1>Log Aktivitas</h1>
    <p>Riwayat aktivitas pengguna di sistem.</p>
</div>

<section class="op-card wd" style="position:relative;z-index:2;grid-column:auto">
    <div class="tw">
        <table>
            <thead><tr><th>Waktu</th><th>Pengguna</th><th>Peran</th><th>Aksi</th></tr></thead>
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
