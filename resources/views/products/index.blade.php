@extends('layouts.app')

@section('title', 'Sản phẩm')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-5xl font-bold text-center mb-12 text-pink-600">Tất cả sản phẩm</h1>

    <!-- Tìm kiếm -->
    <form action="{{ route('products.index') }}" method="GET" class="mb-12 max-w-2xl mx-auto">
        <div class="flex shadow-lg rounded-full overflow-hidden">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm sản phẩm..." 
                   class="flex-1 px-8 py-4 text-lg focus:outline-none">
            <button type="submit" class="bg-pink-600 text-white px-12 py-4 text-lg hover:bg-pink-700 transition">
                Tìm kiếm
            </button>
        </div>
    </form>

    @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            @foreach($products as $product)
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition transform hover:-translate-y-2">
                    <a href="{{ route('products.show', $product->slug) }}">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300x300?text=No+Image' }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-72 object-cover">
                    </a>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2 text-gray-800 line-clamp-2">
                            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-pink-600 transition">
                                {{ $product->name }}
                            </a>
                        </h3>
                        <div class="mb-4">
                            @if($product->sale_price)
                                <span class="text-2xl font-bold text-pink-600">{{ number_format($product->sale_price) }}đ</span>
                                <span class="text-lg text-gray-500 line-through ml-3">{{ number_format($product->price) }}đ</span>
                            @else
                                <span class="text-2xl font-bold text-pink-600">{{ number_format($product->price) }}đ</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="{{ $i <= round($product->rating) ? 'fill-current' : '' }}">★</span>
                                @endfor
                                <span class="text-gray-600 text-sm ml-2">({{ $product->review_count }})</span>
                            </div>
                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-pink-600 text-white px-6 py-2 rounded-full hover:bg-pink-700 transition text-sm font-bold">
                                    Thêm giỏ
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-16">
            {{ $products->appends(request()->query())->links() }}
        </div>
    @else
        <div class="text-center py-20">
            <p class="text-3xl text-gray-500">Không tìm thấy sản phẩm nào phù hợp.</p>
            <a href="{{ route('products.index') }}" class="mt-8 inline-block bg-pink-600 text-white px-8 py-4 rounded-full text-xl hover:bg-pink-700 transition">
                Xem tất cả sản phẩm
            </a>
        </div>
    @endif
</div>
@endsection