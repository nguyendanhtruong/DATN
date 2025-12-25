@extends('layouts.app')

@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold mb-8">Đơn hàng của tôi</h1>

    @if($orders->count() > 0)
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between mb-4">
                        <div>
                            <p class="font-bold">Mã đơn hàng: {{ $order->order_code }}</p>
                            <p>Ngày đặt: {{ $order->created_at->format('d/m/Y H:i') }}</p>
                            <p>Trạng thái: <span class="font-bold text-pink-600">{{ $order->status }}</span></p>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold text-pink-600">{{ number_format($order->total_amount) }}đ</p>
                        </div>
                    </div>
                    <a href="{{ route('orders.show', $order->id) }}" class="text-blue-600 hover:underline">Xem chi tiết đơn hàng</a>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-center text-gray-600 text-xl">Bạn chưa có đơn hàng nào.</p>
    @endif
</div>
@endsection