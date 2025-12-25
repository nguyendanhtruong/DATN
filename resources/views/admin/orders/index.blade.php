@extends('admin.layout')

@section('title', 'Quản lý đơn hàng')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-5xl font-bold mb-12 text-pink-600">Quản lý đơn hàng</h1>

    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        <table class="w-full">
            <thead class="bg-gradient-to-r from-pink-100 to-pink-200">
                <tr>
                    <th class="p-6 text-left font-bold">Mã đơn</th>
                    <th class="p-6 text-left font-bold">Khách hàng</th>
                    <th class="p-6 text-center font-bold">Tổng tiền</th>
                    <th class="p-6 text-center font-bold">Trạng thái</th>
                    <th class="p-6 text-center font-bold">Thanh toán</th>
                    <th class="p-6 text-center font-bold">Ngày đặt</th>
                    <th class="p-6 text-center font-bold">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr class="border-t hover:bg-pink-50 transition">
                        <td class="p-6 font-bold text-pink-600">#{{ $order->order_code }}</td>
                        <td class="p-6">
                            <p class="font-medium">{{ $order->customer_name }}</p>
                            <p class="text-sm text-gray-600">{{ $order->customer_phone }}</p>
                            <p class="text-sm text-gray-600">{{ $order->user?->email ?? 'Khách vãng lai' }}</p>
                        </td>
                        <td class="p-6 text-center font-bold text-lg">{{ number_format($order->total_amount) }}đ</td>
                        <td class="p-6 text-center">
                            <span class="px-4 py-2 rounded-full text-white font-bold
                                {{ $order->status == 'pending' ? 'bg-orange-600' : '' }}
                                {{ $order->status == 'confirmed' ? 'bg-blue-600' : '' }}
                                {{ $order->status == 'shipping' ? 'bg-purple-600' : '' }}
                                {{ $order->status == 'delivered' ? 'bg-green-600' : '' }}
                                {{ $order->status == 'cancelled' || $order->status == 'returned' ? 'bg-red-600' : '' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="p-6 text-center">
                            <span class="px-4 py-2 rounded-full text-white font-bold {{ $order->payment_status == 'paid' ? 'bg-green-600' : 'bg-gray-600' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </td>
                        <td class="p-6 text-center">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="p-6 text-center space-x-4">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 font-bold hover:underline">Xem</a>

                            <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="border rounded px-3 py-1">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="shipping" {{ $order->status == 'shipping' ? 'selected' : '' }}>Shipping</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    <option value="returned" {{ $order->status == 'returned' ? 'selected' : '' }}>Returned</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-12 text-center text-gray-500 text-2xl">
                            Chưa có đơn hàng nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-12">
        {{ $orders->links() }}
    </div>
</div>
@endsection