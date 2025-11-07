@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Produk Tersedia</h2>
    <div class="row">
        @forelse($products as $product)
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5>{{ $product->name }}</h5>
                        <p class="text-muted">Rp {{ number_format($product->price,0,',','.') }}</p>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-primary">Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <p>Tidak ada produk tersedia.</p>
        @endforelse
    </div>
</div>
@endsection
