@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Keranjang Belanja</h1>

    @if(count($cartItems) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($cartItems as $item)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        @if($item['product']->image)
                                            <img src="{{ asset('storage/' . $item['product']->image) }}" class="w-12 h-12 rounded object-cover mr-3">
                                        @else
                                            <div class="w-12 h-12 rounded bg-primary-50 flex items-center justify-center mr-3"><span>🍡</span></div>
                                        @endif
                                        <span class="font-medium text-gray-800">{{ $item['product']->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">Rp {{ number_format($item['product']->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    <form method="POST" action="{{ route('cart.update', $item['product']->id) }}" class="flex items-center">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->stock }}"
                                            class="w-20 rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                                        <button type="submit" class="ml-2 text-primary-600 hover:text-primary-700 text-sm">Update</button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-800">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    <form method="POST" action="{{ route('cart.remove', $item['product']->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    <form method="POST" action="{{ route('cart.clear') }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger text-sm">Kosongkan Keranjang</button>
                    </form>
                </div>
            </div>

            <div>
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="font-bold text-gray-800 text-lg mb-4">Ringkasan</h3>
                    <div class="space-y-2 border-b pb-4 mb-4">
                        @foreach($cartItems as $item)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">{{ $item['product']->name }} x{{ $item['quantity'] }}</span>
                            <span>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="flex justify-between font-bold text-lg">
                        <span>Total</span>
                        <span class="text-primary-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    @auth
                        @if(auth()->user()->isCustomer())
                            <a href="{{ route('customer.checkout') }}" class="btn-primary w-full justify-center mt-6 py-3">Checkout</a>
                        @else
                            <p class="text-sm text-gray-500 mt-4 text-center">Login sebagai customer untuk checkout</p>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-primary w-full justify-center mt-6 py-3">Login untuk Checkout</a>
                    @endauth
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-16">
            <span class="text-5xl block mb-4">🛒</span>
            <h3 class="text-xl font-semibold text-gray-600">Keranjang belanja kosong</h3>
            <p class="text-gray-400 mt-2">Yuk mulai belanja jajanan tradisional!</p>
            <a href="{{ route('catalog.index') }}" class="btn-primary mt-6 inline-block">Lihat Katalog</a>
        </div>
    @endif
</div>
@endsection
