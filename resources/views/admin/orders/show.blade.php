@extends('admin.layout')

@section('title', 'Chi tiết đơn hàng #{{ $order->order_code }}')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-5xl font-bold mb-12 text-pink-600">Chi tiết đơn hàng #{{ $order->order_code }}</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-2xl p-8 mb-8">
                <h2 class="text-3xl font-bold mb-6">Sản phẩm trong đơn</h2>
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-6 text-left">Sản phẩm</th>
                            <th class="p-6 text-center">Giá</th>
                            <th class="p-6 text-center">SL</th>
                            <th class="p-6 text-center">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->order_details as $detail)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="p-6 flex items-center">
                                    <img src="{{ $detail->product_image ?? 'https://via.placeholder.com/100' }}" class="w-20 h-20 object-cover rounded-lg mr-6 shadow">
                                    <span class="font-medium text-lg">{{ $detail->product_name }}</span>
                                </td>
                                <td class="p-6 text-center font-bold">{{ number_format($detail->price) }}đ</td>
                                <td class="p-6 text-center">{{ $detail->quantity }}</td>
                                <td class="p-6 text-center font-bold text-pink-600">{{ number_format($detail->subtotal) }}đ</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-12 text-center text-gray-500">Không có sản phẩm</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <div class="bg-white rounded-2xl shadow-2xl p-8">
                <h2 class="text-3xl font-bold mb-6">Thông tin đơn hàng</h2>
                <div class="space-y-4 text-lg">
                    <p><strong>Khách hàng:</strong> {{ $order->customer_name }}</p>
                    <p><strong>Email:</strong> {{ $order->customer_email ?? 'Không có' }}</p>
                    <p><strong>Điện thoại:</strong> {{ $order->customer_phone }}</p>
                    <p><strong>Địa chỉ:</strong> {{ $order->customer_address }}</p>
                    <p><strong>Phương thức TT:</strong> {{ ucfirst($order->payment_method) }}</p>
                    <p><strong>Trạng thái TT:</strong> 
                        <span class="font-bold {{ $order->payment_status == 'paid' ? 'text-green-600' : 'text-gray-600' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </p>
                    <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>

                <div class="border-t-2 border-pink-200 mt-8 pt-6">
                    <p class="text-4xl font-bold text-pink-600 text-right">
                        Tổng tiền: {{ number_format($order->total_amount) }}đ
                    </p>
                </div>

                <div class="mt-8">
                    <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <label class="block text-lg font-medium mb-2">Cập nhật trạng thái</label>
                        <select name="status" class="w-full border rounded-lg px-4 py-3 mb-4">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="shipping" {{ $order->status == 'shipping' ? 'selected' : '' }}>Shipping</option>
                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            <option value="returned" {{ $order->status == 'returned' ? 'selected' : '' }}>Returned</option>
                        </select>
                        <button type="submit" class="w-full bg-pink-600 text-white py-4 rounded-lg font-bold hover:bg-pink-700 transition">
                            Cập nhật trạng thái
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection