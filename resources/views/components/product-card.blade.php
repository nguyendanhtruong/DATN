<div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300">
    <a href="{{ route('products.show', $product->slug) }}" class="block relative">
        <img src="{{ $product->image ?? 'https://via.placeholder.com/400' }}" alt="{{ $product->name }}" class="w-full h-80 object-cover">
        @if($product->sale_price)
            <div class="absolute top-4 left-4 bg-pink-600 text-white px-3 py-1 rounded-full text-sm font-bold">
                -{{ round((1 - $product->sale_price / $product->price) * 100) }}%
            </div>
        @endif
        @if($product->is_new)
            <div class="absolute top-4 right-4 bg-black text-white px-3 py-1 rounded-full text-sm font-bold">
                NEW
            </div>
        @endif
    </a>
    <div class="p-6">
        <h3 class="font-bold text-lg mb-2 line-clamp-2">
            <a href="{{ route('products.show', $product->slug) }}" class="hover:text-pink-600 transition">
                {{ $product->name }}
            </a>
        </h3>
        <div class="flex items-center mb-4">
            @php $rating = $product->rating ?? 4.8 @endphp
            @for($i = 1; $i <= 5; $i++)
                <span class="text-yellow-400 text-xl {{ $i <= $rating ? 'fill-current' : '' }}">★</span>
            @endfor
            <span class="text-sm text-gray-600 ml-2">({{ $product->review_count ?? 0 }})</span>
        </div>
        <div class="flex items-center justify-between mb-4">
            @if($product->sale_price)
                <span class="text-gray-500 line-through text-lg">{{ number_format($product->price) }}đ</span>
                <span class="text-2xl font-bold text-pink-600">{{ number_format($product->sale_price) }}đ</span>
            @else
                <span class="text-2xl font-bold text-pink-600">{{ number_format($product->price) }}đ</span>
            @endif
        </div>
        <form action="{{ route('cart.add', $product) }}" method="POST">
            @csrf
            <button type="submit" class="w-full bg-pink-600 text-white py-3 rounded-full font-bold hover:bg-pink-700 transition">
                Thêm vào giỏ hàng
            </button>
        </form>
    </div>
</div>