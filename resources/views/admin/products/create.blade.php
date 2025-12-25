@extends('admin.layout')

@section('title', 'Thêm sản phẩm mới')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-4xl font-bold mb-8 text-pink-600">Thêm sản phẩm mới</h1>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="bg-white rounded-2xl shadow-lg p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-lg font-medium mb-2">Tên sản phẩm *</label>
                    <input type="text" name="name" class="w-full border rounded-lg px-4 py-3" required>
                </div>
                <div>
                    <label class="block text-lg font-medium mb-2">Slug *</label>
                    <input type="text" name="slug" class="w-full border rounded-lg px-4 py-3" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-lg font-medium mb-2">Giá gốc *</label>
                    <input type="number" name="price" step="0.01" class="w-full border rounded-lg px-4 py-3" required>
                </div>
                <div>
                    <label class="block text-lg font-medium mb-2">Giá khuyến mãi</label>
                    <input type="number" name="sale_price" step="0.01" class="w-full border rounded-lg px-4 py-3">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-lg font-medium mb-2">Danh mục *</label>
                    <select name="category_id" class="w-full border rounded-lg px-4 py-3" required>
                        <option value="">Chọn danh mục</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-lg font-medium mb-2">Thương hiệu</label>
                    <select name="brand_id" class="w-full border rounded-lg px-4 py-3">
                        <option value="">Không có</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-lg font-medium mb-2">Hình ảnh sản phẩm</label>
                <input type="file" name="image" accept="image/*" class="w-full border rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block text-lg font-medium mb-2">Số lượng tồn kho *</label>
                <input type="number" name="stock" class="w-full border rounded-lg px-4 py-3" required>
            </div>

            <div>
                <label class="block text-lg font-medium mb-2">Mô tả</label>
                <textarea name="description" rows="6" class="w-full border rounded-lg px-4 py-3"></textarea>
            </div>

            <div>
                <label class="block text-lg font-medium mb-2">Trạng thái</label>
                <select name="status" class="w-full border rounded-lg px-4 py-3">
                    <option value="1">Hiển thị</option>
                    <option value="0">Ẩn</option>
                </select>
            </div>

            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.products.index') }}" class="bg-gray-600 text-white px-8 py-4 rounded-lg hover:bg-gray-700 transition">Hủy</a>
                <button type="submit" class="bg-pink-600 text-white px-8 py-4 rounded-lg hover:bg-pink-700 transition font-bold">
                    Thêm sản phẩm
                </button>
            </div>
        </div>
    </form>
</div>
@endsection