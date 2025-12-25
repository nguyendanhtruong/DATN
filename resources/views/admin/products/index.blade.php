@extends('admin.layout')

@section('title', 'Quản lý sản phẩm')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-5xl font-bold text-pink-600">Quản lý sản phẩm</h1>
        <a href="{{ route('admin.products.create') }}" class="bg-green-600 text-white px-8 py-4 rounded-full text-xl font-bold hover:bg-green-700 transition shadow-lg">
            + Thêm sản phẩm mới
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        <table class="w-full">
            <thead class="bg-gradient-to-r from-pink-100 to-pink-200">
                <tr>
                    <th class="p-6 text-left font-bold">ID</th>
                    <th class="p-6 text-left font-bold">Hình ảnh</th>
                    <th class="p-6 text-left font-bold">Tên sản phẩm</th>
                    <th class="p-6 text-center font-bold">Giá</th>
                    <th class="p-6 text-center font-bold">Giá KM</th>
                    <th class="p-6 text-center font-bold">Tồn kho</th>
                    <th class="p-6 text-center font-bold">Trạng thái</th>
                    <th class="p-6 text-center font-bold">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr class="border-t hover:bg-pink-50 transition">
                        <td class="p-6 text-center">{{ $product->id }}</td>
                        <td class="p-6">
                            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/100?text=No+Image' }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-24 h-24 object-cover rounded-xl shadow-md mx-auto">
                        </td>
                        <td class="p-6">
                            <p class="font-bold text-lg">{{ $product->name }}</p>
                            <p class="text-sm text-gray-600">Slug: {{ $product->slug }}</p>
                        </td>
                        <td class="p-6 text-center font-bold text-gray-700">{{ number_format($product->price) }}đ</td>
                        <td class="p-6 text-center font-bold text-pink-600">
                            {{ $product->sale_price ? number_format($product->sale_price) . 'đ' : '-' }}
                        </td>
                        <td class="p-6 text-center">{{ $product->stock }}</td>
                        <td class="p-6 text-center">
                            <span class="px-4 py-2 rounded-full text-white font-bold {{ $product->status ? 'bg-green-600' : 'bg-red-600' }}">
                                {{ $product->status ? 'Hiển thị' : 'Ẩn' }}
                            </span>
                        </td>
                        <td class="p-6 text-center space-x-4">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 font-bold hover:underline">Sửa</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:underline" 
                                        onclick="return confirm('Bạn có chắc muốn xóa sản phẩm "{{ $product->name }}" không?')">
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-12 text-center text-gray-500 text-2xl">
                            Chưa có sản phẩm nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-12">
        {{ $products->links() }}
    </div>
</div>
@endsection 