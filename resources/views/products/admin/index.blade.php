@extends('layouts.app')
@section('title','Admin Produk')

@section('content')
<h2>Produk (Admin)</h2>
<a href="{{ route('products.create') }}" style="padding:6px 12px;background:var(--primary);color:white;border-radius:6px;">Tambah Produk</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table class="table-auto w-full mt-4 border-collapse">
    <thead>
        <tr>
            <th class="border p-2">Nama</th>
            <th class="border p-2">Harga</th>
            <th class="border p-2">Stock</th>
            <th class="border p-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $p)
        <tr>
            <td class="border p-2">{{ $p->name }}</td>
            <td class="border p-2">Rp {{ number_format($p->price,0,',','.') }}</td>
            <td class="border p-2">{{ $p->stock }}</td>
            <td class="border p-2">
                <a href="{{ route('products.edit',$p) }}" style="padding:4px 8px;background:#ccc;">Edit</a>
                <form action="{{ route('products.destroy',$p) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="padding:4px 8px;background:red;color:white;">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
