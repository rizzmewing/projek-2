@extends('layouts.app')
@section('title','Tambah Produk')

@section('content')
<h2>Tambah Produk</h2>

@if($errors->any())
    <ul>
        @foreach($errors->all() as $err)
            <li style="color:red">{{ $err }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ isset($product) ? route('products.update',$product) : route('products.store') }}" method="POST">
    @csrf
    @if(isset($product)) @method('PUT') @endif
    <label>Nama</label>
    <input type="text" name="name" value="{{ $product->name ?? old('name') }}" required>
    <label>Harga</label>
    <input type="number" name="price" value="{{ $product->price ?? old('price') }}" required>
    <label>Stock</label>
    <input type="number" name="stock" value="{{ $product->stock ?? old('stock') }}" required>
    <label>Gambar URL</label>
    <input type="text" name="image_url" value="{{ $product->image_url ?? old('image_url') }}">
    <label>Deskripsi</label>
    <textarea name="description">{{ $product->description ?? old('description') }}</textarea>
    <button type="submit" style="padding:6px 12px;background:var(--primary);color:white;">{{ isset($product) ? 'Update' : 'Tambah' }}</button>
</form>
@endsection
