<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Beauty Glow')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400..700,0..1,-50..200" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 48; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-pink-800 to-pink-900 text-white p-8 shadow-2xl">
            <h1 class="text-4xl font-bold mb-12">Beauty Glow Admin</h1>
            <nav class="space-y-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center py-4 px-6 rounded-lg hover:bg-pink-700 transition">
                    <span class="material-symbols-outlined mr-4">dashboard</span>
                    Dashboard
                </a>
                <a href="{{ route('admin.products.index') }}" class="flex items-center py-4 px-6 rounded-lg hover:bg-pink-700 transition">
                    <span class="material-symbols-outlined mr-4">inventory_2</span>
                    Sản phẩm
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center py-4 px-6 rounded-lg hover:bg-pink-700 transition">
                    <span class="material-symbols-outlined mr-4">local_shipping</span>
                    Đơn hàng
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center py-4 px-6 rounded-lg hover:bg-pink-700 transition">
                    <span class="material-symbols-outlined mr-4">category</span>
                    Danh mục
                </a>
                <a href="{{ route('admin.brands.index') }}" class="flex items-center py-4 px-6 rounded-lg hover:bg-pink-700 transition">
                    <span class="material-symbols-outlined mr-4">branding_watermark</span>
                    Thương hiệu
                </a>
                <hr class="my-8 border-pink-600">
                <a href="{{ route('home') }}" class="flex items-center py-4 px-6 rounded-lg hover:bg-pink-700 transition">
                    <span class="material-symbols-outlined mr-4">home</span>
                    Về trang chủ
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-8">
                    @csrf
                    <button type="submit" class="flex items-center w-full py-4 px-6 rounded-lg hover:bg-pink-700 transition">
                        <span class="material-symbols-outlined mr-4">logout</span>
                        Đăng xuất
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-12">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg mb-8 shadow">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg mb-8 shadow">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>