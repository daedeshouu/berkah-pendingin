@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Dashboard Admin</h3>
    <div class="row g-3">
        <div class="col-md-3">
            <div class="card text-bg-primary"><div class="card-body">
                <div>Total Produk</div><h2>{{ $totalProduk }}</h2>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-success"><div class="card-body">
                <div>Total Kategori</div><h2>{{ $totalKategori }}</h2>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-warning"><div class="card-body">
                <div>Total Pesanan</div><h2>{{ $totalPesanan }}</h2>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-danger"><div class="card-body">
                <div>Pesanan Baru</div><h2>{{ $pesananBaru }}</h2>
            </div></div>
        </div>
    </div>
</div>
@endsection