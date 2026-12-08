@php $j = $jenisLimbah ?? null; @endphp

@if ($errors->any())
    <div class="op-alert warn" role="alert">
        <ul style="margin:0;padding-left:1.2rem">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="op-row">
    <div>
        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $j->nama ?? '') }}" required>
        @error('nama')<p class="op-error" style="margin-top:6px">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="satuan">Satuan</label>
        <input type="text" id="satuan" name="satuan" value="{{ old('satuan', $j->satuan ?? 'ton') }}" required>
        @error('satuan')<p class="op-error" style="margin-top:6px">{{ $message }}</p>@enderror
    </div>
</div>

<div class="op-row">
    <div>
        <label for="persen_acuan">Persentase acuan terhadap TBS (%)</label>
        <input type="number" step="0.01" min="0" max="100" id="persen_acuan" name="persen_acuan" value="{{ old('persen_acuan', $j->persen_acuan ?? '') }}" required>
        @error('persen_acuan')<p class="op-error" style="margin-top:6px">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="kapasitas">Kapasitas penyimpanan</label>
        <input type="number" step="0.01" min="0" id="kapasitas" name="kapasitas" value="{{ old('kapasitas', $j->kapasitas ?? '') }}" required>
        @error('kapasitas')<p class="op-error" style="margin-top:6px">{{ $message }}</p>@enderror
    </div>
</div>

<div class="op-row">
    <div>
        <label for="harga_default">Harga default per ton (boleh kosong)</label>
        <input type="number" step="0.01" min="0" id="harga_default" name="harga_default" value="{{ old('harga_default', $j->harga_default ?? '') }}">
        @error('harga_default')<p class="op-error" style="margin-top:6px">{{ $message }}</p>@enderror
    </div>
    <div style="display:flex;align-items:flex-end;padding-bottom:14px">
        <label style="display:inline-flex;align-items:center;gap:10px;margin:0;cursor:pointer">
            <input type="checkbox" name="aktif" value="1" style="width:auto;padding:0;margin:0;accent-color:var(--acc)" {{ old('aktif', $j->aktif ?? true) ? 'checked' : '' }}>
            Aktif
        </label>
    </div>
</div>
