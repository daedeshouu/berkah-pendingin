@extends('layouts.app')

@section('content')
    <div class="container">
        <section class="page-head">
            <div class="shop-crumb">Toko / Keranjang</div>
            <h1 class="page-title">Keranjang</h1>
        </section>

        @include('admin._alert')

        @if ($items->isEmpty())
            <div class="panel text-center py-5">
                <p class="text-muted mb-3">Keranjang masih kosong.</p>
                <a href="{{ route('katalog') }}" class="btn btn-primary">Lihat katalog</a>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="panel">
                        @foreach ($items as $item)
                            <div class="cart-row">
                                <div class="cart-thumb">
                                    @if ($item['produk']->gambar)
                                        <img src="{{ asset('storage/' . $item['produk']->gambar) }}" alt="{{ $item['produk']->nama }}">
                                    @elseif ($item['produk']->ketebalan)
                                        &Oslash;
                                    @else
                                        {{ mb_strtoupper(mb_substr($item['produk']->nama, 0, 2)) }}
                                    @endif
                                </div>

                                <div class="cart-info">
                                    <div class="p-name">{{ $item['produk']->nama }}</div>
                                    <div class="p-meta mb-0">
                                        Rp {{ number_format($item['produk']->harga, 0, ',', '.') }} / {{ $item['produk']->satuan }}
                                    </div>
                                </div>

                                <form action="{{ route('keranjang.update', $item['produk']) }}" method="POST" class="cart-qty">
                                    @csrf @method('PATCH')
                                    <input type="number" name="jumlah" value="{{ $item['jumlah'] }}" min="1"
                                        max="{{ $item['produk']->stok }}" class="form-control form-control-sm">
                                    <button class="btn btn-sm btn-secondary">Ubah</button>
                                </form>

                                <div class="cart-sub">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>

                                <form action="{{ route('keranjang.hapus', $item['produk']) }}" method="POST"
                                    onsubmit="return confirm('Hapus produk dari keranjang?')">
                                    @csrf @method('DELETE')
                                    <button class="cart-del" aria-label="Hapus">&times;</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="panel">
                        <div class="filter-title mb-2">Ringkasan</div>
                        <div class="summary-row">
                            <span class="text-muted">Jumlah jenis produk</span>
                            <span>{{ $items->count() }}</span>
                        </div>
                        <div class="summary-row mb-3">
                            <span class="text-muted">Total</span>
                            <span class="summary-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <form action="{{ route('pesanan.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Alamat pengiriman</label>
                                <textarea name="alamat_pengiriman" rows="3"
                                    class="form-control @error('alamat_pengiriman') is-invalid @enderror">{{ old('alamat_pengiriman') }}</textarea>
                                @error('alamat_pengiriman')
                                <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Catatan (opsional)</label>
                                <textarea name="catatan" rows="2" class="form-control">{{ old('catatan') }}</textarea>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary">Buat Pesanan</button>
                                <a href="{{ route('katalog') }}" class="btn btn-secondary">Lanjut Belanja</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection