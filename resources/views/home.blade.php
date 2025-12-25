@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-5xl font-bold text-center mb-12 text-pink-600">Chào mừng đến Beauty Glow</h1>

    <h2 class="text-3xl font-bold mb-8">Sản phẩm nổi bật</h2>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        @foreach($featured as $product)
            @include('components.product-card')
        @endforeach
    </div>

    <h2 class="text-3xl font-bold mt-16 mb-8">Sản phẩm mới</h2>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        @foreach($new as $product)
            @include('components.product-card')
        @endforeach
    </div>
</div>
@endsection