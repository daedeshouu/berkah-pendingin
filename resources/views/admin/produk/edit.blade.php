@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Edit Produk</h3>
        <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.produk._form')
        </form>
    </div>
@endsection