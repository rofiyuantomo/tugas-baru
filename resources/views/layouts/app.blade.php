<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Arfa Tenongan') - Jajanan Tradisional</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    {{-- Navbar --}}
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <span class="text-2xl">🍡</span>
                        <span class="text-xl font-bold text-primary-700">Arfa Tenongan</span>
                    </a>
                    <div class="hidden md:flex ml-10 space-x-4">
                        <a href="{{ route('home') }}" class="px-3 py-2 text-sm font-medium {{ request()->routeIs('home') ? 'text-primary-600 border-b-2 border-primary-600' : 'text-gray-600 hover:text-primary-600' }}">Beranda</a>
                        <a href="{{ route('catalog.index') }}" class="px-3 py-2 text-sm font-medium {{ request()->routeIs('catalog.*') ? 'text-primary-600 border-b-2 border-primary-600' : 'text-gray-600 hover:text-primary-600' }}">Katalog</a>
                        <a href="{{ route('about') }}" class="px-3 py-2 text-sm font-medium {{ request()->routeIs('about') ? 'text-primary-600 border-b-2 border-primary-600' : 'text-gray-600 hover:text-primary-600' }}">Tentang</a>
                        <a href="{{ route('contact') }}" class="px-3 py-2 text-sm font-medium {{ request()->routeIs('contact') ? 'text-primary-600 border-b-2 border-primary-600' : 'text-gray-600 hover:text-primary-600' }}">Kontak</a>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <a href="{{ route('cart.index') }}" class="relative text-gray-600 hover:text-primary-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                        </svg>
                        @php $cartCount = count(session('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-primary-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </a>

                    @guest
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-primary-600">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-primary text-sm">Daftar</a>
                    @else
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center text-sm font-medium text-gray-600 hover:text-primary-600">
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50" style="display: none;">
                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Dashboard Admin</a>
                                @elseif(Auth::user()->isPenitip())
                                    <a href="{{ route('penitip.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Dashboard Penitip</a>
                                @else
                                    <a href="{{ route('customer.orders.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Pesanan Saya</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Keluar</button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div class="md:hidden border-t" x-data="{ mobileOpen: false }">
            <button @click="mobileOpen = !mobileOpen" class="w-full px-4 py-2 text-sm text-gray-500 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <div x-show="mobileOpen" class="px-2 pt-2 pb-3 space-y-1" style="display: none;">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-base font-medium text-gray-600 hover:text-primary-600">Beranda</a>
                <a href="{{ route('catalog.index') }}" class="block px-3 py-2 text-base font-medium text-gray-600 hover:text-primary-600">Katalog</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 text-base font-medium text-gray-600 hover:text-primary-600">Tentang</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 text-base font-medium text-gray-600 hover:text-primary-600">Kontak</a>
            </div>
        </div>
    </nav>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg" role="alert">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg" role="alert">
                {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-800 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-bold mb-4 flex items-center space-x-2">
                        <span>🍡</span>
                        <span>Arfa Tenongan</span>
                    </h3>
                    <p class="text-gray-400 text-sm">Jajanan tradisional khas Solo yang autentik dan lezat. Menyediakan berbagai macam jajanan pasar tradisional.</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Alamat</h3>
                    <p class="text-gray-400 text-sm">Jl. Merapi No.31, Pondang, Banaran,<br>Kec. Grogol, Kabupaten Sukoharjo,<br>Jawa Tengah 57552</p>
                    <a href="https://maps.app.goo.gl/oecgHqZwfurYxrwK6?g_st=aw" target="_blank" class="text-primary-400 hover:text-primary-300 text-sm mt-2 inline-block">Lihat di Google Maps &rarr;</a>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Menu</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="{{ route('catalog.index') }}" class="hover:text-primary-400">Katalog</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-primary-400">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-primary-400">Hubungi Kami</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} Arfa Tenongan. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
