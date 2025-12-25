@extends('layouts.app')

@section('title', 'Giỏ hàng')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-5xl font-bold text-center mb-12 text-pink-600">Giỏ hàng của bạn</h1>

    @if(count($cart) > 0)
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-pink-100 to-pink-200">
                    <tr>
                        <th class="p-8 text-left font-bold">Sản phẩm</th>
                        <th class="p-8 text-center font-bold">Giá</th>
                        <th class="p-8 text-center font-bold">Số lượng</th>
                        <th class="p-8 text-center font-bold">Thành tiền</th>
                        <th class="p-8 text-center font-bold">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $item)
                        @php
                            $subtotal = $item['price'] * $item['quantity'];
                        @endphp
                        <tr class="border-t hover:bg-pink-50 transition">
                            <td class="p-8">
                                <div class="flex items-center">
                                    <!-- HÌNH ẢNH ĐẸP LUNG LINH -->
                                    <img src="{{ $item['image'] ? asset('storage/' . $item['image']) : 'https://via.placeholder.com/120?text=No+Image' }}" 
                                         alt="{{ $item['name'] }}" 
                                         class="w-28 h-28 object-cover rounded-xl shadow-lg mr-6">

                                    <div>
                                        <a href="{{ route('products.show', $item['slug']) }}" class="text-2xl font-bold hover:text-pink-600 transition">
                                            {{ $item['name'] }}
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td class="p-8 text-center font-bold text-xl">
                                {{ number_format($item['price']) }}đ
                            </td>
                            <td class="p-8 text-center">
                                <form action="{{ route('cart.update') }}" method="POST" class="inline-flex items-center">
                                    @csrf
                                    <input type="hidden" name="quantity[{{ $id }}]" value="{{ $item['quantity'] }}">
                                    <button type="button" onclick="decrement(this)" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-l-lg text-xl">-</button>
                                    <input type="text" value="{{ $item['quantity'] }}" class="w-20 text-center border-t border-b py-2 text-xl font-bold" readonly>
                                    <button type="button" onclick="increment(this)" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-r-lg text-xl">+</button>
                                </form>
                            </td>
                            <td class="p-8 text-center font-bold text-2xl text-pink-600">
                                {{ number_format($subtotal) }}đ
                            </td>
                            <td class="p-8 text-center">
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-red-600 font-bold hover:text-red-800 text-xl" onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">
                                        Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gradient-to-r from-pink-100 to-pink-200">
                    <tr>
                        <td colspan="3" class="p-8 text-right text-3xl font-bold">Tổng cộng:</td>
                        <td class="p-8 text-center text-4xl font-bold text-pink-600">{{ number_format($total) }}đ</td>
                        <td class="p-8"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-12 text-right">
            <a href="{{ route('checkout') }}" class="bg-pink-600 text-white px-16 py-6 rounded-full text-3xl font-bold hover:bg-pink-700 transition shadow-2xl">
                Thanh toán ngay
            </a>
        </div>

        <script>
            function increment(button) {
                const input = button.previousElementSibling.previousElementSibling;
                input.value = parseInt(input.value) + 1;
                input.form.submit();
            }
            function decrement(button) {
                const input = button.nextElementSibling.nextElementSibling;
                if (parseInt(input.value) > 1) {
                    input.value = parseInt(input.value) - 1;
                    input.form.submit();
                }
            }
        </script>
    @else
        <div class="text-center py-32">
            <p class="text-4xl text-gray-500 mb-8">Giỏ hàng của bạn đang trống</p>
            <a href="{{ route('products.index') }}" class="bg-pink-600 text-white px-12 py-6 rounded-full text-2xl font-bold hover:bg-pink-700 transition shadow-lg">
                Tiếp tục mua sắm
            </a>
        </div>
    @endif
</div>
@endsection