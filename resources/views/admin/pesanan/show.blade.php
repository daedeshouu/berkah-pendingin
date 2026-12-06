@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Detail Pesanan {{ $pesanan->kode }}</h3>
        @include('admin._alert')

        <p class="mb-1">Pelanggan: {{ $pesanan->user->name }} ({{ $pesanan->user->email }})</p>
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

        <form action="{{ route('admin.pesanan.update', $pesanan) }}" method="POST" class="row g-2 align-items-center mb-3"
            onsubmit="return confirm('Yakin mengubah status pesanan?')">
            @csrf @method('PUT')
            <div class="col-auto">Status saat ini: @include('_status', ['status' => $pesanan->status])</div>
            @if ($pesanan->status !== 'dibatalkan')
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        @foreach (['diproses', 'dikirim', 'selesai', 'dibatalkan'] as $s)
                            <option value="{{ $s }}" @selected($pesanan->status === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto"><button class="btn btn-primary">Update Status</button></div>
            @endif
        </form>

        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
@endsection