@extends('layouts.app')

@section('title', 'Chi tiết đơn hàng #{{ $order->order_code }}')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-5xl font-bold mb-12 text-pink-600">Chi tiết đơn hàng #{{ $order->order_code }}</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-2xl p-8 mb-8">
                <h2 class="text-3xl font-bold mb-6">Sản phẩm trong đơn hàng</h2>
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-6 text-left">Sản phẩm</th>
                            <th class="p-6 text-center">Giá</th>
                            <th class="p-6 text-center">Số lượng</th>
                            <th class="p-6 text-center">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->order_details as $detail)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="p-6 flex items-center">
                                    <!-- SỬA HÌNH ẢNH ĐỂ HIỂN THỊ ĐÚNG -->
                                    <img src="{{ $detail->product_image ? asset('storage/' . $detail->product_image) : 'https://via.placeholder.com/100?text=No+Image' }}" 
                                         alt="{{ $detail->product_name }}" 
                                         class="w-24 h-24 object-cover rounded-xl shadow-lg mr-6">

                                    <span class="font-medium text-xl">{{ $detail->product_name }}</span>
                                </td>
                                <td class="p-6 text-center font-bold">{{ number_format($detail->price) }}đ</td>
                                <td class="p-6 text-center">{{ $detail->quantity }}</td>
                                <td class="p-6 text-center font-bold text-pink-600">{{ number_format($detail->subtotal) }}đ</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-12 text-center text-gray-500 text-xl">
                                    Không có sản phẩm nào trong đơn hàng này.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <div class="bg-white rounded-2xl shadow-2xl p-8">
                <h2 class="text-3xl font-bold mb-6">Thông tin giao hàng</h2>
                <div class="space-y-4 text-lg">
                    <p><strong>Họ tên:</strong> {{ $order->customer_name }}</p>
                    <p><strong>Email:</strong> {{ $order->customer_email ?? 'Chưa cung cấp' }}</p>
                    <p><strong>Điện thoại:</strong> {{ $order->customer_phone }}</p>
                    <p><strong>Địa chỉ:</strong> {{ $order->customer_address }}</p>
                    <p><strong>Phương thức thanh toán:</strong> {{ ucfirst($order->payment_method) }}</p>
                    <p><strong>Trạng thái:</strong> 
                        <span class="font-bold text-pink-600 text-xl">{{ ucfirst($order->status) }}</span>
                    </p>
                    <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>

                <div class="border-t-2 border-pink-200 mt-8 pt-6">
                    <p class="text-4xl font-bold text-pink-600 text-right">
                        Tổng tiền: {{ number_format($order->total_amount) }}đ
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection