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
    <div style="margin:0 0 16px;padding:12px 16px;border-radius:12px;background:#e8f3e6;color:#2f6b3a;font-weight:600">
        ✓ {{ session('sukses') }}
    </div>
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
                    @forelse ($riwayat as $r)
                        <tr>
                            <td>{{ $r->tanggal->format('d M') }}</td>
                            <td>{{ $r->jenisLimbah->nama ?? '-' }}</td>
                            <td>{{ rtrim(rtrim(number_format($r->jumlah, 2, ',', '.'), '0'), ',') }}</td>
                            <td>{{ $rp($r->harga_per_ton) }}</td>
                            <td>{{ $rp($r->jumlah * $r->harga_per_ton) }}</td>
                            <td>{{ $r->pembeli->nama ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;padding:24px">Belum ada penjualan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(function () {
  const jenis  = document.getElementById('jenis-jual');
  const harga  = document.getElementById('harga-jual');
  const jumlah = document.getElementById('jumlah-jual');
  const info   = document.getElementById('info-stok');
  const total  = document.getElementById('total-jual');

  const rupiah = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

  function hitung() {
    total.textContent = rupiah((parseFloat(jumlah.value) || 0) * (parseInt(harga.value) || 0));
  }

  function gantiJenis(isiHarga) {
    const opt = jenis.options[jenis.selectedIndex];
    if (!opt) return;
    info.textContent = 'Stok tersedia: ' + (parseFloat(opt.dataset.stok) || 0).toLocaleString('id-ID') + ' ton';
    if (isiHarga) harga.value = opt.dataset.harga;
    hitung();
  }

  jenis.addEventListener('change', () => gantiJenis(true));
  jumlah.addEventListener('input', hitung);
  harga.addEventListener('input', hitung);

  // Saat halaman dibuka, isi harga otomatis hanya kalau masih kosong
  gantiJenis(!harga.value);
})();
</script>
@endsection