@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Katalog Produk</h3>

        <form method="GET" action="{{ route('katalog') }}" class="row g-2 mb-4">
            <div class="col-md-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari produk...">
            </div>
            <div class="col-md-4">
                <select name="kategori" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" @selected(request('kategori') == $kategori->id)>
                            {{ $kategori->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-primary">Cari</button>
            </div>
        </form>

        <div class="row g-3">
            @forelse ($produks as $produk)
                <div class="col-sm-6 col-lg-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <span class="badge text-bg-secondary mb-2">{{ $produk->kategori->nama }}</span>
                            <h6 class="card-title">{{ $produk->nama }}</h6>
                            <div class="fw-bold">Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                <small class="text-muted fw-normal">/ {{ $produk->satuan }}</small>
                            </div>
                            <small class="text-muted">Stok: {{ $produk->stok }}</small>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">Produk tidak ditemukan.</p>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $produks->links() }}
        </div>
    </div>
@endsection