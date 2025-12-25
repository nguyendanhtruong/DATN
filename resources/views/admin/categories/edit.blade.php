@extends('admin.layout')

@section('title', 'Sửa danh mục')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-4xl font-bold mb-8 text-pink-600">Sửa danh mục: {{ $category->name }}</h1>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="bg-white rounded-2xl shadow-lg p-8 space-y-6">
            <div>
                <label class="block text-lg font-medium mb-2">Tên danh mục *</label>
                <input type="text" name="name" value="{{ $category->name }}" class="w-full border rounded-lg px-4 py-3" required>
            </div>

            <div>
                <label class="block text-lg font-medium mb-2">Slug *</label>
                <input type="text" name="slug" value="{{ $category->slug }}" class="w-full border rounded-lg px-4 py-3" required>
            </div>

            <div>
                <label class="block text-lg font-medium mb-2">Mô tả</label>
                <textarea name="description" rows="5" class="w-full border rounded-lg px-4 py-3">{{ $category->description }}</textarea>
            </div>

            <div>
                <label class="block text-lg font-medium mb-2">Hình ảnh hiện tại</label>
                @if($category->image)
                    <img src="{{ asset('storage/' . $category->image) }}" class="w-48 h-48 object-cover rounded-lg mb-4">
                @else
                    <p class="text-gray-500 mb-4">Chưa có hình ảnh</p>
                @endif
                <label class="block text-lg font-medium mb-2">Thay đổi hình ảnh</label>
                <input type="file" name="image" accept="image/*" class="w-full border rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block text-lg font-medium mb-2">Trạng thái</label>
                <select name="status" class="w-full border rounded-lg px-4 py-3">
                    <option value="1" {{ $category->status ? 'selected' : '' }}>Hiển thị</option>
                    <option value="0" {{ !$category->status ? 'selected' : '' }}>Ẩn</option>
                </select>
            </div>

            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.categories.index') }}" class="bg-gray-600 text-white px-8 py-4 rounded-lg hover:bg-gray-700 transition">Hủy</a>
                <button type="submit" class="bg-pink-600 text-white px-8 py-4 rounded-lg hover:bg-pink-700 transition font-bold">
                    Cập nhật danh mục
                </button>
            </div>
        </div>
    </form>
</div>
@endsection