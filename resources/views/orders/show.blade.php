@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Detail Pesanan</h1>
        <a href="{{ route('customer.orders.index') }}" class="btn-secondary">&larr; Kembali</a>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div>
                <span class="text-sm text-gray-500">No. Pesanan</span>
                <p class="font-bold text-gray-800">{{ $order->order_number }}</p>
            </div>
            <div>
                <span class="text-sm text-gray-500">Tanggal</span>
                <p class="font-medium text-gray-800">{{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
            <div>
                <span class="text-sm text-gray-500">Status</span>
                <p class="mt-1">
                    <span class="px-3 py-1 rounded-full text-xs font-medium
                        {{ $order->status == 'completed' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $order->status == 'confirmed' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $order->status == 'processing' ? 'bg-indigo-100 text-indigo-800' : '' }}
                        {{ $order->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </p>
            </div>
            <div>
                <span class="text-sm text-gray-500">Pembayaran</span>
                <p class="mt-1">
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $order->payment_status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $order->payment_status == 'paid' ? 'Lunas' : 'Belum Bayar' }}
                    </span>
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t pt-4">
            <div>
                <span class="text-sm text-gray-500">Alamat Pengiriman</span>
                <p class="text-gray-800">{{ $order->shipping_address }}</p>
            </div>
            <div>
                <span class="text-sm text-gray-500">No. Telepon</span>
                <p class="text-gray-800">{{ $order->phone }}</p>
            </div>
            <div>
                <span class="text-sm text-gray-500">Metode Pembayaran</span>
                <p class="text-gray-800">{{ $order->payment_method == 'cash' ? 'Bayar di Tempat' : 'Transfer Bank' }}</p>
            </div>
            @if($order->notes)
            <div>
                <span class="text-sm text-gray-500">Catatan</span>
                <p class="text-gray-800">{{ $order->notes }}</p>
            </div>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($order->items as $item)
                <tr>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $item->product->name ?? 'Produk dihapus' }}</td>
                    <td class="px-6 py-4 text-gray-600">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $item->quantity }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-50">
                <tr>
                    <td colspan="3" class="px-6 py-4 text-right font-bold text-gray-800">Total</td>
                    <td class="px-6 py-4 font-bold text-lg text-primary-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
