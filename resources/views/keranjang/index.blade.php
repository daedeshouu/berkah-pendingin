@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Keranjang Belanja</h3>
        @include('admin._alert')

        @if ($items->isEmpty())
            <p class="text-muted">Keranjang masih kosong. <a href="{{ route('katalog') }}">Lihat katalog</a></p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th style="width:170px">Jumlah</th>
                            <th>Subtotal</th>
                            <th style="width:90px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item['produk']->nama }}</td>
                                <td>Rp {{ number_format($item['produk']->harga, 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('keranjang.update', $item['produk']) }}" method="POST"
                                        class="d-flex gap-2">
                                        @csrf @method('PATCH')
                                        <input type="number" name="jumlah" value="{{ $item['jumlah'] }}" min="1"
                                            max="{{ $item['produk']->stok }}" class="form-control form-control-sm">
                                        <button class="btn btn-sm btn-outline-secondary">Ubah</button>
                                    </form>
                                </td>
                                <td>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('keranjang.hapus', $item['produk']) }}" method="POST"
                                        onsubmit="return confirm('Hapus produk dari keranjang?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total</th>
                            <th colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <h5 class="mt-4">Data Pengiriman</h5>
            <form action="{{ route('pesanan.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Alamat Pengiriman</label>
                    <textarea name="alamat_pengiriman" rows="3"
                        class="form-control @error('alamat_pengiriman') is-invalid @enderror">{{ old('alamat_pengiriman') }}</textarea>
                    @error('alamat_pengiriman')
                    <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea name="catatan" rows="2" class="form-control">{{ old('catatan') }}</textarea>
                </div>
                <button class="btn btn-primary">Buat Pesanan</button>
                <a href="{{ route('katalog') }}" class="btn btn-secondary">Lanjut Belanja</a>
            </form>
        @endif
    </div>
@endsection