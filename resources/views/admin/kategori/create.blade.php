@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Tambah Kategori</h3>
        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf
            @include('admin.kategori._form')
        </form>
    </div>
@endsection