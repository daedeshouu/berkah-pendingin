@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Tambah Produk</h3>
        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.produk._form')
        </form>
    </div>
@endsection