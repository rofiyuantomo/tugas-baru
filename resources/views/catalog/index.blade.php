@extends('layouts.app')

@section('title', 'Katalog')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Katalog Jajanan</h1>

    {{-- Filters --}}
    <div class="bg-white rounded-lg shadow-sm p-4 mb-8">
        <form method="GET" action="{{ route('catalog.index') }}" class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari jajanan..."
                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div class="w-48">
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <select name="category" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-48">
                <label class="block text-sm font-medium text-gray-700 mb-1">Urutkan</label>
                <select name="sort" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                </select>
            </div>
            <button type="submit" class="btn-primary">Filter</button>
            <a href="{{ route('catalog.index') }}" class="btn-secondary">Reset</a>
        </form>
    </div>

    {{-- Products Grid --}}
    @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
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
                    @php
                        $avgRating = $product->reviews->avg('rating');
                        $reviewCount = $product->reviews->count();
                    @endphp
                    @if($reviewCount > 0)
                        <div class="flex items-center mt-2">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= round($avgRating) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                            <span class="text-xs text-gray-500 ml-1">({{ $reviewCount }})</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between mt-3">
                        <span class="text-lg font-bold text-primary-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <span class="text-xs text-gray-400">Stok: {{ $product->stock }}</span>
                    </div>
                    <a href="{{ route('catalog.show', $product->slug) }}" class="mt-3 block text-center btn-primary w-full">Lihat Detail</a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $products->appends(request()->query())->links() }}
        </div>
    @else
        <div class="text-center py-16">
            <span class="text-5xl block mb-4">🔍</span>
            <h3 class="text-xl font-semibold text-gray-600">Produk tidak ditemukan</h3>
            <p class="text-gray-400 mt-2">Coba ubah filter pencarian Anda</p>
        </div>
    @endif
</div>
@endsection
