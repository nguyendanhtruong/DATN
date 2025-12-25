@extends('admin.layout')

@section('title', 'Thêm danh mục mới')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-4xl font-bold mb-8 text-pink-600">Thêm danh mục mới</h1>

    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="bg-white rounded-2xl shadow-lg p-8 space-y-6">
            <div>
                <label class="block text-lg font-medium mb-2">Tên danh mục *</label>
                <input type="text" name="name" class="w-full border rounded-lg px-4 py-3" required>
            </div>

            <div>
                <label class="block text-lg font-medium mb-2">Slug *</label>
                <input type="text" name="slug" class="w-full border rounded-lg px-4 py-3" required>
            </div>

            <div>
                <label class="block text-lg font-medium mb-2">Mô tả</label>
                <textarea name="description" rows="5" class="w-full border rounded-lg px-4 py-3"></textarea>
            </div>

            <div>
                <label class="block text-lg font-medium mb-2">Hình ảnh danh mục</label>
                <input type="file" name="image" accept="image/*" class="w-full border rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block text-lg font-medium mb-2">Trạng thái</label>
                <select name="status" class="w-full border rounded-lg px-4 py-3">
                    <option value="1">Hiển thị</option>
                    <option value="0">Ẩn</option>
                </select>
            </div>

            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.categories.index') }}" class="bg-gray-600 text-white px-8 py-4 rounded-lg hover:bg-gray-700 transition">Hủy</a>
                <button type="submit" class="bg-pink-600 text-white px-8 py-4 rounded-lg hover:bg-pink-700 transition font-bold">
                    Thêm danh mục
                </button>
            </div>
        </div>
    </form>
</div>
@endsection