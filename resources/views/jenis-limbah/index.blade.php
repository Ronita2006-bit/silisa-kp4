@extends('layouts.silisa')

@section('title', 'Jenis Limbah & Harga · SiLiSa')
@section('trail', 'Jenis Limbah & Harga')

@push('styles')
<link rel="stylesheet" href="{{ asset('template/css/admin.css') }}">
@endpush

@section('content')
<div class="hd hd-aksi">
    <div class="teks">
        <span class="eb">Data Master</span>
        <h1>Jenis Limbah &amp; Harga</h1>
        <p>Kelola jenis limbah padat, persentase acuan, kapasitas, dan harga standar.</p>
    </div>
    <a class="op-btn" href="{{ route('jenis-limbah.create') }}">
        <svg class="i" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg> Tambah jenis limbah
    </a>
</div>

@if (session('success'))
    <div class="op-alert ok" role="status">{{ session('success') }}</div>
@endif

<section class="op-card wd" style="position:relative;z-index:2;grid-column:auto">
    <div class="tw" tabindex="0" role="region" aria-label="Daftar jenis limbah">
        <table>
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Satuan</th>
                    <th scope="col">Acuan (%)</th>
                    <th scope="col">Kapasitas</th>
                    <th scope="col">Harga default</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jenisLimbah as $item)
                    <tr>
                        <td>{{ $jenisLimbah->firstItem() + $loop->index }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->satuan }}</td>
                        <td>{{ rtrim(rtrim(number_format($item->persen_acuan, 2, ',', '.'), '0'), ',') }}</td>
                        <td>{{ number_format($item->kapasitas, 0, ',', '.') }} {{ $item->satuan }}</td>
                        <td>{{ $item->harga_default !== null ? 'Rp ' . number_format($item->harga_default, 0, ',', '.') : '-' }}</td>
                        <td><span class="pill {{ $item->aktif ? 'ok' : 'bad' }}">{{ $item->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="jl-aksi">
                                <a class="jl-edit" href="{{ route('jenis-limbah.edit', $item) }}"><svg class="i"><use href="#ed"/></svg> Edit</a>
                                <form action="{{ route('jenis-limbah.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus {{ $item->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="jl-edit jl-del"><svg class="i"><use href="#tr"/></svg> Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8">Belum ada data jenis limbah.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:18px 30px">{{ $jenisLimbah->links() }}</div>
</section>
@endsection
