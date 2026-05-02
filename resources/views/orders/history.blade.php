@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Riwayat Pesanan</h1>

    @if($orders->count() > 0)
        <div class="space-y-4">
            @foreach($orders as $order)
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                    <div>
                        <span class="font-bold text-gray-800">{{ $order->order_number }}</span>
                        <span class="text-sm text-gray-500 ml-3">{{ $order->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="px-3 py-1 rounded-full text-xs font-medium
                            {{ $order->status == 'completed' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $order->status == 'confirmed' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $order->status == 'processing' ? 'bg-indigo-100 text-indigo-800' : '' }}
                            {{ $order->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $order->payment_status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $order->payment_status == 'paid' ? 'Lunas' : 'Belum Bayar' }}
                        </span>
                    </div>
                </div>
                <div class="border-t pt-3">
                    @foreach($order->items as $item)
                    <div class="flex items-center justify-between py-2">
                        <span class="text-gray-600">{{ $item->product->name ?? 'Produk dihapus' }} x{{ $item->quantity }}</span>
                        <span class="text-gray-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>
                <div class="border-t pt-3 flex items-center justify-between">
                    <span class="font-bold text-lg text-primary-600">Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    <a href="{{ route('customer.orders.show', $order) }}" class="btn-secondary text-sm">Detail</a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    @else
        <div class="text-center py-16">
            <span class="text-5xl block mb-4">📦</span>
            <h3 class="text-xl font-semibold text-gray-600">Belum ada pesanan</h3>
            <a href="{{ route('catalog.index') }}" class="btn-primary mt-6 inline-block">Mulai Belanja</a>
        </div>
    @endif
</div>
@endsection
