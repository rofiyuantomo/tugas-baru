@extends('layouts.dashboard')
@section('title', 'Monitoring Penjualan')
@section('sidebar') @include('penitip.sidebar') @endsection

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Monitoring Penjualan</h1>

<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Pesanan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($salesItems as $item)
            <tr>
                <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $item->order->order_number }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $item->product->name }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $item->order->customer->name }}</td>
                <td class="px-6 py-4 text-sm">{{ $item->quantity }}</td>
                <td class="px-6 py-4 text-sm font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        {{ $item->order->status == 'completed' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $item->order->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $item->order->status == 'processing' ? 'bg-indigo-100 text-indigo-800' : '' }}
                        {{ $item->order->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                        {{ ucfirst($item->order->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $item->order->created_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">Belum ada penjualan</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $salesItems->links() }}</div>
@endsection
