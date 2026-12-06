@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Detail Pesanan {{ $pesanan->kode }}</h3>
        @include('admin._alert')

        <p class="mb-1">Status: @include('_status', ['status' => $pesanan->status])</p>
        <p class="mb-1">Tanggal: {{ $pesanan->created_at->format('d/m/Y H:i') }}</p>
        <p class="mb-1">Alamat: {{ $pesanan->alamat_pengiriman }}</p>
        <p class="mb-3">Catatan: {{ $pesanan->catatan ?? '-' }}</p>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesanan->details as $detail)
                        <tr>
                            <td>{{ $detail->produk->nama }}</td>
                            <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                            <td>{{ $detail->jumlah }}</td>
                            <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total</th>
                        <th>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
@endsection