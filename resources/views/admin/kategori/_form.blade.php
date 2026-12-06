<div class="mb-3">
    <label class="form-label">Nama Kategori</label>
    <input type="text" name="nama" value="{{ old('nama', $kategori->nama ?? '') }}"
        class="form-control @error('nama') is-invalid @enderror">
    @error('nama')
    <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" rows="3"
        class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
    <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Batal</a>