<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beauty Glow')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400..700,0..1,-50..200" />
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <!-- Header -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-3xl font-bold text-pink-600">Beauty Glow</a>

            <nav class="hidden md:flex space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-pink-600 font-medium transition">Trang chủ</a>
                <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-pink-600 font-medium transition">Sản phẩm</a>
                <a href="{{ route('cart.index') }}" class="text-gray-700 hover:text-pink-600 font-medium transition">Giỏ hàng</a>
            </nav>

            <div class="flex items-center space-x-6">
                <!-- Giỏ hàng icon -->
                <a href="{{ route('cart.index') }}" class="relative">
                    <span class="material-symbols-outlined text-3xl text-gray-700">shopping_bag</span>
                    @if(session('cart') && count(session('cart')) > 0)
                        <span class="absolute -top-2 -right-2 bg-pink-600 text-white text-xs rounded-full w-6 h-6 flex items-center justify-center font-bold">
                            {{ count(session('cart')) }}
                        </span>
                    @endif
                </a>

                <!-- Khi chưa đăng nhập -->
                @guest
                    <a href="{{ route('login') }}" class="bg-pink-600 text-white px-6 py-3 rounded-full hover:bg-pink-700 transition font-medium">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="text-pink-600 hover:underline font-medium">Đăng ký</a>
                @else
                    <!-- Khi đã đăng nhập -->
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-700">Xin chào, {{ Auth::user()->name }}</span>

                        <!-- Profile - dùng link cứng tạm vì Breeze chưa cài đầy đủ route -->
                        <a href="/profile" class="text-gray-700 hover:text-pink-600 transition font-medium">Profile</a>

                        <a href="{{ route('orders.index') }}" class="text-gray-700 hover:text-pink-600 transition font-medium">Đơn hàng</a>

                        @if(Auth::user()->role == 'admin')
                            <a href="/admin" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition font-medium">Admin</a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-pink-600 hover:underline font-medium transition">Đăng xuất</button>
                        </form>
                    </div>
                @endguest
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Beauty Glow</h2>
            <p class="mb-2">Nguyễn Danh Trường - 2210900071 - K22CNT4</p>
            <p>© 2025 Beauty Glow. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>