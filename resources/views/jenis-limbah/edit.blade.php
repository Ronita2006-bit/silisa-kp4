@extends('layouts.silisa')

@section('title', 'Edit Jenis Limbah · SiLiSa')
@section('trail', 'Jenis Limbah & Harga / Edit')

@section('content')
<div class="hd hd-aksi">
    <div class="teks">
        <span class="eb">Data Master</span>
        <h1>Edit Jenis Limbah</h1>
        <p>Perbarui data kategori limbah, kapasitas penyimpanan, dan harga standar.</p>
    </div>
    <a class="op-btn" href="{{ route('jenis-limbah.index') }}">Kembali</a>
</div>

<section class="op-card" style="position:relative;z-index:2">
    <h2 style="margin-bottom:4px">Form Jenis Limbah</h2>
    <p class="sub">Ubah data jenis limbah yang diperlukan, lalu perbarui.</p>
    <form action="{{ route('jenis-limbah.update', $jenisLimbah) }}" method="POST">
        @csrf
        @method('PUT')
        @include('jenis-limbah._form')
        <button type="submit" class="op-btn" style="margin-top:20px">Perbarui <svg class="i"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
    </form>
</section>
@endsection
