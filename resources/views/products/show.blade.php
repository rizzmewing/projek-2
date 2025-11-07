@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $product->name }}</h2>
    <p><strong>Harga:</strong> Rp {{ number_format($product->price,0,',','.') }}</p>
    <p><strong>Stok:</strong> {{ $product->stock }}</p>
    <p>{{ $product->description }}</p>

    @auth
        <form action="{{ route('cart.add', $product) }}" method="POST">
            @csrf
            <button class="btn btn-success">Tambah ke Keranjang</button>
        </form>
    @else
        <p><a href="{{ route('login') }}">Login</a> untuk membeli produk.</p>
    @endauth
</div>
@endsection