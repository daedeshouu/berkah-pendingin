@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Edit Kategori</h3>
        <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.kategori._form')
        </form>
    </div>
@endsection