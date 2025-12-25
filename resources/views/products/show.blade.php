@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Ảnh sản phẩm -->
        <div>
            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/600' }}" 
                 alt="{{ $product->name }}" 
                 class="w-full rounded-2xl shadow-2xl object-cover">

            <!-- Gallery ảnh phụ (nếu có) -->
            @if($product->gallery)
                <div class="grid grid-cols-4 gap-4 mt-8">
                    @foreach(json_decode($product->gallery, true) as $img)
                        <img src="{{ asset('storage/' . $img) }}" class="w-full h-32 object-cover rounded-lg shadow hover:opacity-80 transition cursor-pointer">
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Thông tin sản phẩm -->
        <div>
            <h1 class="text-5xl font-bold mb-6 text-gray-800">{{ $product->name }}</h1>

            <!-- Rating -->
            <div class="flex items-center mb-6">
                @php $rating = round($product->rating) @endphp
                @for($i = 1; $i <= 5; $i++)
                    <span class="text-yellow-400 text-3xl {{ $i <= $rating ? 'fill-current' : '' }}">★</span>
                @endfor
                <span class="ml-4 text-xl text-gray-600">({{ $product->review_count }} đánh giá)</span>
            </div>

            <!-- Giá -->
            <div class="mb-8">
                @if($product->sale_price)
                    <span class="text-3xl text-gray-500 line-through mr-6">{{ number_format($product->price) }}đ</span>
                    <span class="text-5xl font-bold text-pink-600">{{ number_format($product->sale_price) }}đ</span>
                @else
                    <span class="text-5xl font-bold text-pink-600">{{ number_format($product->price) }}đ</span>
                @endif
            </div>

            <!-- Mô tả ngắn -->
            <p class="text-xl mb-6 text-gray-700 leading-relaxed">{{ $product->short_description }}</p>

            <!-- Mô tả chi tiết -->
            <div class="mb-8">
                <h3 class="text-2xl font-bold mb-4">Mô tả sản phẩm</h3>
                <div class="prose max-w-none text-gray-700">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </div>

            <!-- Nút thêm giỏ hàng -->
            <form action="{{ route('cart.add', $product) }}" method="POST" class="mb-8">
                @csrf
                <div class="flex items-center space-x-6">
                    <button type="submit" class="bg-pink-600 text-white px-12 py-5 rounded-full text-2xl font-bold hover:bg-pink-700 transition shadow-2xl">
                        Thêm vào giỏ hàng
                    </button>
                    <p class="text-lg text-gray-600">Còn lại: <strong>{{ $product->stock }}</strong> sản phẩm</p>
                </div>
            </form>

            <!-- Thông tin bổ sung -->
            <div class="grid grid-cols-2 gap-6 text-lg">
                <p><strong>Danh mục:</strong> {{ $product->category->name ?? 'N/A' }}</p>
                <p><strong>Thương hiệu:</strong> {{ $product->brand->name ?? 'N/A' }}</p>
            </div>
        </div>
    </div>

    <!-- Đánh giá (giữ nguyên phần cũ hoặc cải tiến sau) -->
    <div class="mt-20">
        <h2 class="text-4xl font-bold mb-8">Đánh giá khách hàng</h2>
        @forelse($product->reviews as $review)
            <div class="bg-white p-8 rounded-2xl shadow-lg mb-8">
                <div class="flex items-center mb-4">
                    <div class="bg-gray-300 rounded-full w-12 h-12 flex items-center justify-center text-white font-bold mr-4">
                        {{ strtoupper(substr($review->user->name ?? 'K', 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-bold text-lg">{{ $review->user->name ?? 'Khách hàng ẩn danh' }}</p>
                        <div class="flex text-yellow-400">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= $review->rating ? 'fill-current' : '' }}">★</span>
                            @endfor
                        </div>
                    </div>
                </div>
                <p class="text-lg text-gray-700">{{ $review->comment }}</p>
            </div>
        @empty
            <p class="text-center text-2xl text-gray-500 py-12">Chưa có đánh giá nào.</p>
        @endforelse
    </div>
</div>
@endsection