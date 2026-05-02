@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumb --}}
    <nav class="mb-6 text-sm">
        <a href="{{ route('catalog.index') }}" class="text-primary-600 hover:text-primary-700">Katalog</a>
        <span class="text-gray-400 mx-2">/</span>
        @if($product->category)
            <a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}" class="text-primary-600 hover:text-primary-700">{{ $product->category->name }}</a>
            <span class="text-gray-400 mx-2">/</span>
        @endif
        <span class="text-gray-500">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
        {{-- Image --}}
        <div>
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-96 object-cover rounded-lg shadow-md">
            @else
                <div class="w-full h-96 bg-primary-50 rounded-lg flex items-center justify-center">
                    <span class="text-8xl">🍡</span>
                </div>
            @endif
        </div>

        {{-- Details --}}
        <div>
            @if($product->category)
                <span class="text-sm text-primary-600 font-medium">{{ $product->category->name }}</span>
            @endif
            <h1 class="text-3xl font-bold text-gray-800 mt-2">{{ $product->name }}</h1>

            <div class="flex items-center mt-3 space-x-4">
                <span class="text-sm text-gray-500">oleh <span class="font-medium text-gray-700">{{ $product->penitip->name }}</span></span>
                @php
                    $avgRating = $product->reviews->avg('rating');
                    $reviewCount = $product->reviews->count();
                @endphp
                @if($reviewCount > 0)
                    <div class="flex items-center">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= round($avgRating) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                        <span class="text-sm text-gray-500 ml-1">{{ number_format($avgRating, 1) }} ({{ $reviewCount }} ulasan)</span>
                    </div>
                @endif
            </div>

            <div class="mt-6">
                <span class="text-3xl font-bold text-primary-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            </div>

            <div class="mt-4">
                <span class="text-sm {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                    {{ $product->stock > 0 ? 'Stok tersedia: ' . $product->stock : 'Stok habis' }}
                </span>
            </div>

            @if($product->description)
                <div class="mt-6">
                    <h3 class="font-semibold text-gray-800 mb-2">Deskripsi</h3>
                    <p class="text-gray-600">{{ $product->description }}</p>
                </div>
            @endif

            @if($product->stock > 0)
                <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-8">
                    @csrf
                    <div class="flex items-center space-x-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                class="w-24 rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                        </div>
                        <div class="pt-5">
                            <button type="submit" class="btn-primary py-3 px-8">
                                Tambah ke Keranjang
                            </button>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>

    {{-- Reviews Section --}}
    <div class="border-t pt-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Ulasan ({{ $reviewCount }})</h2>

        @auth
            @if(auth()->user()->isCustomer())
                <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
                    <h3 class="font-semibold text-gray-800 mb-4">Tulis Ulasan</h3>
                    <form method="POST" action="{{ route('catalog.review', $product) }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Rating</label>
                            <select name="rating" class="rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
                                <option value="5">5 - Sangat Bagus</option>
                                <option value="4">4 - Bagus</option>
                                <option value="3">3 - Cukup</option>
                                <option value="2">2 - Kurang</option>
                                <option value="1">1 - Sangat Kurang</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Komentar</label>
                            <textarea name="comment" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500" placeholder="Tulis ulasan Anda..."></textarea>
                        </div>
                        <button type="submit" class="btn-primary">Kirim Ulasan</button>
                    </form>
                </div>
            @endif
        @endauth

        @if($product->reviews->count() > 0)
            <div class="space-y-4">
                @foreach($product->reviews as $review)
                    <div class="bg-white rounded-lg shadow-sm p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="font-medium text-gray-800">{{ $review->user->name }}</span>
                                <div class="flex items-center mt-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                            </div>
                            <span class="text-sm text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        @if($review->comment)
                            <p class="mt-2 text-gray-600">{{ $review->comment }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-center py-8">Belum ada ulasan untuk produk ini.</p>
        @endif
    </div>

    {{-- Related Products --}}
    @if($relatedProducts->count() > 0)
    <div class="border-t pt-8 mt-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Produk Terkait</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
            <div class="bg-white border rounded-lg overflow-hidden hover:shadow-lg transition">
                @if($related->image)
                    <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="w-full h-40 object-cover">
                @else
                    <div class="w-full h-40 bg-primary-50 flex items-center justify-center">
                        <span class="text-4xl">🍡</span>
                    </div>
                @endif
                <div class="p-3">
                    <h3 class="font-semibold text-gray-800 text-sm">{{ $related->name }}</h3>
                    <span class="text-primary-600 font-bold">Rp {{ number_format($related->price, 0, ',', '.') }}</span>
                    <a href="{{ route('catalog.show', $related->slug) }}" class="mt-2 block text-center btn-primary text-xs w-full">Lihat</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
