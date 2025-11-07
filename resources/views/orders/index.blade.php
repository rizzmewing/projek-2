@extends('layouts.app')

@section('title','Pesanan - Toko Kopi')

@section('content')
<h2>Pesanan Anda</h2>

@if($orders->count())
    @foreach($orders as $order)
        <div class="order-item" style="padding:10px;background:white;margin-bottom:10px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.1);">
            <h4>Order #{{ $order->id }} - {{ $order->created_at->format('d/m/Y H:i') }} - Total: Rp {{ number_format($order->total,0,',','.') }}</h4>
            <ul>
                @foreach($order->items as $item)
                    <li>{{ $item->product->name }} x {{ $item->qty }} = Rp {{ number_format($item->price * $item->qty,0,',','.') }}</li>
                @endforeach
            </ul>
        </div>
    @endforeach
@else
    <p>Belum ada pesanan.</p>
@endif
@endsection
