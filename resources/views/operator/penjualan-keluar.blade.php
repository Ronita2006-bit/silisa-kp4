@extends('layouts.silisa')

@section('title', 'Penjualan keluar · SiLiSa')
@section('trail', 'Penjualan keluar')

@section('content')
@php
    $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');

    // Harga awal per jenis (tetap bisa diubah operator saat mengisi form)
    $hargaAwal = [
        'tandan kosong' => 150000,
        'cangkang'      => 600000,
        'serat'         => 250000,
    ];
@endphp

@if (session('sukses'))
    <div class="op-alert ok" role="status">{{ session('sukses') }}</div>
@endif
@if (session('gagal'))
    <div class="op-alert bad" role="alert">{{ session('gagal') }}</div>
@endif
@if ($errors->getBag('editPenjualan')->any())
    <div class="op-alert bad" role="alert">{{ $errors->getBag('editPenjualan')->first() }}</div>
@endif

<div class="hd">
    <div class="eb">Operator</div>
    <h1>Penjualan keluar</h1>
    <p>Catat limbah yang dijual ke pembeli. Total dihitung otomatis dari jumlah dan harga per ton.</p>
</div>

<div class="grid">
    <section class="op-card fm" style="--d:1;grid-column:1/-1">
        <h2>Catat penjualan</h2>
        <p class="sub">Isi data penjualan, lalu simpan.</p>

        @if ($pembeliList->isEmpty())
            <p class="op-error">Belum ada pembeli. Tambahkan dulu di halaman <a href="{{ route('pembeli') }}">Pembeli</a>.</p>
        @endif

        <form method="POST" action="{{ route('penjualan.store') }}">
            @csrf
            <div class="op-row">
                <div>
                    <label for="tgl-jual">Tanggal</label>
                    <input type="date" id="tgl-jual" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}">
                    @error('tanggal')<p class="op-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="jenis-jual">Jenis limbah</label>
                    <select id="jenis-jual" name="jenis_limbah_id">
                        @foreach ($jenisList as $j)
                            <option value="{{ $j->id }}"
                                    data-stok="{{ $stokPerJenis[$j->id] ?? 0 }}"
                                    data-harga="{{ $hargaAwal[strtolower($j->nama)] ?? 0 }}"
                                    @selected(old('jenis_limbah_id') == $j->id)>
                                {{ $j->nama }}
                            </option>
                        @endforeach
                    </select>
                    <small id="info-stok" style="display:block;margin-top:6px;opacity:.75"></small>
                    @error('jenis_limbah_id')<p class="op-error">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="op-row">
                <div>
                    <label for="jumlah-jual">Jumlah (ton)</label>
                    <input type="number" id="jumlah-jual" name="jumlah" step="0.01" min="0" placeholder="0,0" value="{{ old('jumlah') }}">
                    @error('jumlah')<p class="op-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="harga-jual">Harga per ton (Rp)</label>
                    <input type="number" id="harga-jual" name="harga_per_ton" min="0" value="{{ old('harga_per_ton') }}">
                    @error('harga_per_ton')<p class="op-error">{{ $message }}</p>@enderror
                </div>
            </div>
            <label for="pembeli-jual">Pembeli</label>
            <select id="pembeli-jual" name="pembeli_id">
                @foreach ($pembeliList as $p)
                    <option value="{{ $p->id }}" @selected(old('pembeli_id') == $p->id)>{{ $p->nama }}</option>
                @endforeach
            </select>
            @error('pembeli_id')<p class="op-error">{{ $message }}</p>@enderror

            <p style="margin:16px 0 0;font-weight:700">Total: <span id="total-jual">Rp 0</span></p>

            <button type="submit" class="op-btn" @disabled($pembeliList->isEmpty())>
                Simpan penjualan <svg class="i"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </button>
        </form>
    </section>

    <section class="op-card wd full" style="--d:2">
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
                        <th scope="col">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayat as $r)
                        <tr>
                            <td>{{ $r->tanggal->format('d M') }}</td>
                            <td>{{ $r->jenisLimbah->nama ?? '-' }}</td>
                            <td>{{ rtrim(rtrim(number_format($r->jumlah, 2, ',', '.'), '0'), ',') }}</td>
                            <td>{{ $rp($r->harga_per_ton) }}</td>
                            <td>{{ $rp($r->jumlah * $r->harga_per_ton) }}</td>
                            <td>{{ $r->pembeli->nama ?? '-' }}</td>
                            <td>
                                <div class="op-aksi">
                                    <button type="button"
                                            class="op-act"
                                            data-modal-buka="modalEditPenjualan"
                                            data-action="{{ route('penjualan.update', $r) }}"
                                            data-tanggal="{{ $r->tanggal->toDateString() }}"
                                            data-jenis="{{ $r->jenis_limbah_id }}"
                                            data-pembeli="{{ $r->pembeli_id }}"
                                            data-jumlah="{{ $r->jumlah }}"
                                            data-harga="{{ $r->harga_per_ton }}"><svg class="i"><use href="#ed"/></svg> Edit</button>
                                    <form method="POST" action="{{ route('penjualan.destroy', $r) }}"
                                          onsubmit="return confirm('Hapus transaksi penjualan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="op-act del"><svg class="i"><use href="#tr"/></svg> Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;padding:24px">Belum ada penjualan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<dialog id="modalEditPenjualan" class="op-card op-modal" aria-labelledby="judulEditPenjualan">
    <div class="op-modal-body">
        <button type="button" class="op-modal-x" data-modal-tutup aria-label="Tutup">
            <svg class="i" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
        <h2 id="judulEditPenjualan">Edit penjualan</h2>
        <p class="sub">Perbarui data transaksi penjualan, lalu simpan.</p>

        <form method="POST" action="#">
            @csrf
            @method('PUT')
            <div class="op-modal-fields">
                <div>
                    <label for="edit-tgl-jual">Tanggal</label>
                    <input type="date" id="edit-tgl-jual" name="tanggal" data-field="tanggal" required>
                </div>
                <div>
                    <label for="edit-jenis-jual">Jenis limbah</label>
                    <select id="edit-jenis-jual" name="jenis_limbah_id" data-field="jenis" required>
                        @foreach ($jenisList as $j)
                            <option value="{{ $j->id }}">{{ $j->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="edit-pembeli-jual">Pembeli</label>
                    <select id="edit-pembeli-jual" name="pembeli_id" data-field="pembeli" required>
                        @foreach ($pembeliList as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="edit-jumlah-jual">Jumlah (ton)</label>
                    <input type="number" id="edit-jumlah-jual" name="jumlah" step="0.01" min="0.01" data-field="jumlah" required>
                </div>
                <div>
                    <label for="edit-harga-jual">Harga per ton (Rp)</label>
                    <input type="number" id="edit-harga-jual" name="harga_per_ton" min="0" data-field="harga" required>
                </div>
            </div>
            <p style="margin:0 0 18px;font-weight:700">Total: <span id="edit-total-jual">Rp 0</span></p>
            <button type="submit" class="op-btn">Simpan perubahan <svg class="i"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
        </form>
    </div>
</dialog>
@endsection