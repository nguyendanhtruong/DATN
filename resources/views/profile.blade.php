@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-5xl font-bold mb-8 text-pink-600">Thông tin cá nhân</h1>
    <div class="bg-white p-10 rounded-2xl shadow-2xl">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <p class="text-lg mb-6"><strong>Họ và tên:</strong> {{ Auth::user()->name }}</p>
                <p class="text-lg mb-6"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                <p class="text-lg mb-6"><strong>Điện thoại:</strong> {{ Auth::user()->phone ?? 'Chưa cập nhật' }}</p>
                <p class="text-lg mb-6"><strong>Địa chỉ:</strong> {{ Auth::user()->address ?? 'Chưa cập nhật' }}</p>
                <p class="text-lg mb-6"><strong>Quyền:</strong> 
                    <span class="font-bold text-pink-600">
                        {{ Auth::user()->role == 'admin' ? 'Quản trị viên' : 'Khách hàng' }}
                    </span>
                </p>
            </div>
            <div class="flex items-center justify-center">
                <div class="bg-gray-200 rounded-full w-48 h-48 flex items-center justify-center text-6xl font-bold text-gray-500">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection