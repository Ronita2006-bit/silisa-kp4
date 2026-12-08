@extends('layouts.silisa')

@section('title', 'Tambah Jenis Limbah · SiLiSa')
@section('trail', 'Jenis Limbah & Harga / Tambah')

@section('content')
<div class="hd hd-aksi">
    <div class="teks">
        <span class="eb">Data Master</span>
        <h1>Tambah Jenis Limbah</h1>
        <p>Tambahkan kategori limbah baru beserta persentase acuan, kapasitas, dan harga standar.</p>
    </div>
    <a class="op-btn" href="{{ route('jenis-limbah.index') }}">Kembali</a>
</div>

<section class="op-card" style="position:relative;z-index:2">
    <h2 style="margin-bottom:4px">Form Jenis Limbah</h2>
    <p class="sub">Lengkapi data jenis limbah di bawah ini, lalu simpan.</p>
    <form action="{{ route('jenis-limbah.store') }}" method="POST">
        @csrf
        @include('jenis-limbah._form', ['jenisLimbah' => null])
        <button type="submit" class="op-btn" style="margin-top:20px">Simpan <svg class="i"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
    </form>
</section>
@endsection
