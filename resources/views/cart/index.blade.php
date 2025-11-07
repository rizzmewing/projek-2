@extends('layouts.app')

@section('title','Keranjang')

@section('content')
<h2 class="text-2xl font-bold mb-4">Keranjang Belanja</h2>

@if(count($cart) > 0)
    <table class="w-full bg-white rounded-lg shadow-lg">
        <thead>
            <tr>
                <th class="p-2 text-left">Produk</th>
                <th class="p-2">Harga</th>
                <th class="p-2">Qty</th>
                <th class="p-2">Subtotal</th>
                <th class="p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cart as $id => $item)
            <tr>
                <td class="p-2">{{ $item['name'] }}</td>
                <td class="p-2">Rp {{ number_format($item['price'],0,',','.') }}</td>
                <td class="p-2">
                    <form action="{{ route('cart.update', $id) }}" method="POST">
                        @csrf
                        <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" class="qty-input">
                        <button type="submit" class="px-2 py-1 bg-primary text-white rounded">Update</button>
                    </form>
                </td>
                <td class="p-2">Rp {{ number_format($item['price'] * $item['qty'],0,',','.') }}</td>
                <td class="p-2">
                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-2 py-1 bg-red-500 text-white rounded">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p class="mt-4 text-lg font-semibold">Total: Rp {{ number_format($total,0,',','.') }}</p>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <button type="submit" class="mt-2 px-4 py-2 bg-green-500 text-white rounded">Checkout</button>
    </form>

    <form action="{{ route('cart.clear') }}" method="POST" class="mt-2">
        @csrf
        @method('DELETE')
        <button type="submit" class="px-4 py-2 bg-gray-500 text-white rounded">Kosongkan Keranjang</button>
    </form>

@else
    <p>Keranjang Anda kosong.</p>
@endif
@endsection
