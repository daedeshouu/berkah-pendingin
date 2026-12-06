<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Kategori</label>
        <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategoris as $kategori)
                <option value="{{ $kategori->id }}" @selected(old('kategori_id', $produk->kategori_id ?? '') == $kategori->id)>
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>
        @error('kategori_id')
        <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="nama" value="{{ old('nama', $produk->nama ?? '') }}"
            class="form-control @error('nama') is-invalid @enderror">
        @error('nama')
        <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label">Ketebalan</label>
        <input type="number" step="0.05" min="0.15" max="1.60" name="ketebalan"
            value="{{ old('ketebalan', $produk->ketebalan ?? '') }}"
            class="form-control @error('ketebalan') is-invalid @enderror">
        <div class="form-text">Isi hanya untuk kawat (0.15 - 1.60).</div>
        @error('ketebalan')
        <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label">Satuan</label>
        <input type="text" name="satuan" value="{{ old('satuan', $produk->satuan ?? 'pcs') }}"
            class="form-control @error('satuan') is-invalid @enderror">
        @error('satuan')
        <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" min="0" name="harga" value="{{ old('harga', $produk->harga ?? '') }}"
            class="form-control @error('harga') is-invalid @enderror">
        @error('harga')
        <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label">Stok</label>
        <input type="number" min="0" name="stok" value="{{ old('stok', $produk->stok ?? 0) }}"
            class="form-control @error('stok') is-invalid @enderror">
        @error('stok')
        <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" rows="3"
        class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
    <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Gambar (maks. 2 MB)</label>
    @if (!empty($produk->gambar))
        <div class="mb-2">
            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="Gambar produk" class="img-thumbnail"
                style="max-height:120px">
        </div>
    @endif
    <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror">
    @error('gambar')
    <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Batal</a>