@extends('admin.layout')

@section('title', 'Quản lý danh mục')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-5xl font-bold text-pink-600">Quản lý danh mục</h1>
        <a href="{{ route('admin.categories.create') }}" class="bg-green-600 text-white px-8 py-4 rounded-full text-xl font-bold hover:bg-green-700 transition shadow-lg">
            + Thêm danh mục mới
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        <table class="w-full">
            <thead class="bg-gradient-to-r from-pink-100 to-pink-200">
                <tr>
                    <th class="p-6 text-left font-bold">ID</th>
                    <th class="p-6 text-left font-bold">Hình ảnh</th>
                    <th class="p-6 text-left font-bold">Tên danh mục</th>
                    <th class="p-6 text-center font-bold">Slug</th>
                    <th class="p-6 text-center font-bold">Trạng thái</th>
                    <th class="p-6 text-center font-bold">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr class="border-t hover:bg-pink-50 transition">
                        <td class="p-6 text-center">{{ $category->id }}</td>
                        <td class="p-6">
                            <img src="{{ $category->image ? asset('storage/' . $category->image) : 'https://via.placeholder.com/100?text=No+Image' }}" 
                                 alt="{{ $category->name }}" 
                                 class="w-24 h-24 object-cover rounded-xl shadow-md mx-auto">
                        </td>
                        <td class="p-6 font-bold text-lg">{{ $category->name }}</td>
                        <td class="p-6 text-center text-gray-600">{{ $category->slug }}</td>
                        <td class="p-6 text-center">
                            <span class="px-4 py-2 rounded-full text-white font-bold {{ $category->status ? 'bg-green-600' : 'bg-red-600' }}">
                                {{ $category->status ? 'Hiển thị' : 'Ẩn' }}
                            </span>
                        </td>
                        <td class="p-6 text-center space-x-4">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600 font-bold hover:underline">Sửa</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:underline" 
                                        onclick="return confirm('Bạn có chắc muốn xóa danh mục "{{ $category->name }}" không?')">
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-12 text-center text-gray-500 text-2xl">
                            Chưa có danh mục nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-12">
        {{ $categories->links() }}
    </div>
</div>
@endsection