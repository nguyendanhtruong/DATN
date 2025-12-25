@extends('admin.layout')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-5xl font-bold mb-12 text-pink-600">Chào mừng Admin!</h1>

    <!-- Thống kê nhanh -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
        <div class="bg-white p-8 rounded-2xl shadow-2xl text-center transform hover:scale-105 transition">
            <span class="material-symbols-outlined text-6xl text-pink-600 mb-4">inventory_2</span>
            <h3 class="text-2xl font-semibold text-gray-700">Tổng sản phẩm</h3>
            <p class="text-5xl font-bold text-pink-600 mt-4">{{ $totalProducts }}</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-2xl text-center transform hover:scale-105 transition">
            <span class="material-symbols-outlined text-6xl text-blue-600 mb-4">shopping_cart</span>
            <h3 class="text-2xl font-semibold text-gray-700">Tổng đơn hàng</h3>
            <p class="text-5xl font-bold text-blue-600 mt-4">{{ $totalOrders }}</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-2xl text-center transform hover:scale-105 transition">
            <span class="material-symbols-outlined text-6xl text-orange-600 mb-4">hourglass_empty</span>
            <h3 class="text-2xl font-semibold text-gray-700">Đơn chờ xử lý</h3>
            <p class="text-5xl font-bold text-orange-600 mt-4">{{ $pendingOrders }}</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-2xl text-center transform hover:scale-105 transition">
            <span class="material-symbols-outlined text-6xl text-green-600 mb-4">attach_money</span>
            <h3 class="text-2xl font-semibold text-gray-700">Doanh thu hôm nay</h3>
            <p class="text-4xl font-bold text-green-600 mt-4">{{ number_format($todayRevenue) }}đ</p>
        </div>
    </div>

    <!-- Chào mừng -->
    <div class="text-center mt-16">
        <p class="text-2xl text-gray-700">Chào mừng bạn trở lại, <strong class="text-pink-600">{{ Auth::user()->name }}</strong>!</p>
        <p class="text-xl text-gray-600 mt-4">Hôm nay là {{ now()->format('d/m/Y') }}</p>
    </div>
</div>
@endsection