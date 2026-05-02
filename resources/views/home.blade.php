@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-gradient-to-br from-primary-600 to-primary-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Arfa Tenongan</h1>
                <p class="text-xl md:text-2xl text-primary-100 mb-4">Jajanan Tradisional Khas Solo</p>
                <p class="text-lg text-primary-200 mb-8 max-w-2xl mx-auto">Nikmati kelezatan jajanan pasar tradisional yang autentik. Diproduksi oleh para mitra penitip terpercaya dengan resep turun-temurun.</p>
                <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('catalog.index') }}" class="bg-white text-primary-700 px-8 py-3 rounded-lg font-semibold hover:bg-primary-50 transition">Lihat Katalog</a>
                    <a href="{{ route('about') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-primary-700 transition">Tentang Kami</a>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H0Z" fill="#F9FAFB"/>
            </svg>
        </div>
    </section>

    {{-- Info Bar --}}
    <section class="bg-gray-50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="flex items-center space-x-4 bg-white p-4 rounded-lg shadow-sm">
                    <div class="bg-primary-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Lokasi Strategis</h3>
                        <p class="text-sm text-gray-500">Jl. Merapi No.31, Grogol, Sukoharjo</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4 bg-white p-4 rounded-lg shadow-sm">
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Rating 4.9</h3>
                        <p class="text-sm text-gray-500">Terpercaya di Google Maps</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4 bg-white p-4 rounded-lg shadow-sm">
                    <div class="bg-green-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Segar Setiap Hari</h3>
                        <p class="text-sm text-gray-500">Dibuat fresh oleh para mitra</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories --}}
    @if($categories->count() > 0)
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-gray-800 text-center mb-8">Kategori Jajanan</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($categories as $category)
                <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="bg-white rounded-lg shadow-sm p-6 text-center hover:shadow-md transition group">
                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-16 h-16 mx-auto mb-3 rounded-full object-cover">
                    @else
                        <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-primary-100 flex items-center justify-center">
                            <span class="text-2xl">🍡</span>
                        </div>
                    @endif
                    <h3 class="font-semibold text-gray-800 group-hover:text-primary-600">{{ $category->name }}</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $category->products_count }} produk</p>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Featured Products --}}
    @if($featuredProducts->count() > 0)
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-gray-800">Jajanan Terbaru</h2>
                <p class="text-gray-500 mt-2">Pilihan jajanan tradisional segar dari para mitra penitip kami</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                <div class="bg-white border rounded-lg overflow-hidden hover:shadow-lg transition group">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <div class="w-full h-48 bg-primary-50 flex items-center justify-center">
                            <span class="text-5xl">🍡</span>
                        </div>
                    @endif
                    <div class="p-4">
                        @if($product->category)
                            <span class="text-xs text-primary-600 font-medium">{{ $product->category->name }}</span>
                        @endif
                        <h3 class="font-semibold text-gray-800 mt-1">{{ $product->name }}</h3>
                        <p class="text-sm text-gray-500 mt-1">oleh {{ $product->penitip->name }}</p>
                        <div class="flex items-center justify-between mt-3">
                            <span class="text-lg font-bold text-primary-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <span class="text-xs text-gray-400">Stok: {{ $product->stock }}</span>
                        </div>
                        <a href="{{ route('catalog.show', $product->slug) }}" class="mt-3 block text-center btn-primary w-full">Lihat Detail</a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-10">
                <a href="{{ route('catalog.index') }}" class="btn-secondary px-8 py-3">Lihat Semua Produk &rarr;</a>
            </div>
        </div>
    </section>
    @endif

    {{-- CTA Section --}}
    <section class="py-16 bg-primary-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Ingin Menitipkan Jajanan Anda?</h2>
            <p class="text-gray-600 mb-8 max-w-2xl mx-auto">Bergabunglah sebagai mitra penitip di Arfa Tenongan. Titipkan jajanan tradisional Anda dan kami yang bantu menjualnya!</p>
            <a href="{{ route('register') }}" class="btn-primary px-8 py-3 text-base">Daftar Sebagai Penitip</a>
        </div>
    </section>
@endsection
