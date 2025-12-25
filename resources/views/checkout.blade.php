@extends('layouts.app')

@section('title', 'Thanh toán')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold mb-8">Thanh toán</h1>
    <form action="{{ route('checkout.process') }}" method="POST" class="bg-white p-8 rounded-lg shadow">
        @csrf
        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block mb-2 font-medium">Họ tên</label>
                <input type="text" name="customer_name" class="w-full border rounded px-4 py-2" required>
            </div>
            <div>
                <label class="block mb-2 font-medium">Số điện thoại</label>
                <input type="text" name="customer_phone" class="w-full border rounded px-4 py-2" required>
            </div>
            <div class="col-span-2">
                <label class="block mb-2 font-medium">Địa chỉ giao hàng</label>
                <textarea name="customer_address" class="w-full border rounded px-4 py-2" rows="4" required></textarea>
            </div>
            <div>
                <label class="block mb-2 font-medium">Phương thức thanh toán</label>
                <select name="payment_method" class="w-full border rounded px-4 py-2">
                    <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                    <option value="bank">Chuyển khoản ngân hàng</option>
                </select>
            </div>
        </div>
        <div class="mt-8 text-right">
            <button type="submit" class="bg-pink-600 text-white px-8 py-4 rounded-full font-bold hover:bg-pink-700 transition">
                Đặt hàng
            </button>
        </div>
    </form>
</div>
@endsection