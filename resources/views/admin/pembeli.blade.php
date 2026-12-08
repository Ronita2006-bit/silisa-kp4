@extends('layouts.silisa')

@section('title', 'Data Pembeli · SiLiSa')
@section('trail', 'Data Pembeli')

@section('content')
<div class="hd">
    <span class="eb">Data Master</span>
    <h1>Data Pembeli</h1>
    <p>Daftar mitra pembeli yang tercatat di sistem.</p>
</div>

<section class="op-card wd" style="position:relative;z-index:2;grid-column:auto">
    <div class="tw">
        <table>
            <thead><tr><th>No</th><th>Nama</th><th>Kontak</th></tr></thead>
            <tbody>
                @forelse ($pembeli as $p)
                    <tr>
                        <td>{{ $pembeli->firstItem() + $loop->index }}</td>
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->kontak ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">Belum ada pembeli.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:18px 30px">{{ $pembeli->links() }}</div>
</section>
@endsection
