<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'UD Makmur Jaya Daging')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
    <header class="bg-[#5a1f24] text-white">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-[#5a1f24] font-bold">KITA</div>
            </a>

            <nav class="hidden lg:flex space-x-6 mx-auto">
                <a href="{{ route('home') }}" class="text-white hover:opacity-90 transition">Beranda</a>
                <a href="/tentang-kami" class="text-white hover:opacity-90 transition">Tentang Kami</a>
                <a href="/katalog-produk" class="text-white hover:opacity-90 transition">Katalog Produk</a>
                <a href="/hubungi-kami" class="text-white hover:opacity-90 transition">Hubungi Kami</a>
            </nav>

            <div class="flex items-center space-x-3">
                <div class="hidden md:block">
                    <div class="relative">
                        <input type="search" placeholder="Cari Produk Disini..." class="w-64 pl-4 pr-10 py-2 rounded-full bg-white text-gray-800 focus:outline-none">
                        <button class="absolute right-1 top-1/2 -translate-y-1/2 text-gray-600 px-3">🔍</button>
                    </div>
                </div>
                <button class="md:hidden text-white">☰</button>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-gray-900 text-gray-200 mt-16 py-8">
        <div class="container mx-auto px-4 text-center text-sm">
            &copy; {{ date('Y') }} UD Makmur Jaya Daging. All rights reserved.
        </div>
    </footer>
</body>
</html>
