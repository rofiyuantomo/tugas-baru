@extends('layouts.dashboard')
@section('title', 'Detail Pesanan')
@section('sidebar') @include('admin.sidebar') @endsection

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Detail Pesanan {{ $order->order_number }}</h1>
    <a href="{{ route('admin.orders.index') }}" class="btn-secondary">&larr; Kembali</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h3 class="font-bold text-gray-800 mb-4">Item Pesanan</h3>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Penitip</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($order->items as $item)
                    <tr>
                        <td class="px-4 py-3">{{ $item->product->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $item->product->penitip->name ?? '-' }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $item->quantity }}</td>
                        <td class="px-4 py-3 font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="4" class="px-4 py-3 text-right font-bold">Total</td>
                        <td class="px-4 py-3 font-bold text-primary-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-bold text-gray-800 mb-4">Info Pesanan</h3>
            <dl class="space-y-3 text-sm">
                <div><dt class="text-gray-500">Customer</dt><dd class="font-medium">{{ $order->customer->name }}</dd></div>
                <div><dt class="text-gray-500">Telepon</dt><dd>{{ $order->phone }}</dd></div>
                <div><dt class="text-gray-500">Alamat</dt><dd>{{ $order->shipping_address }}</dd></div>
                <div><dt class="text-gray-500">Metode Bayar</dt><dd>{{ $order->payment_method == 'cash' ? 'COD' : 'Transfer' }}</dd></div>
                @if($order->notes)<div><dt class="text-gray-500">Catatan</dt><dd>{{ $order->notes }}</dd></div>@endif
            </dl>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-bold text-gray-800 mb-4">Update Status</h3>
            <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}">
                @csrf @method('PATCH')
                <select name="status" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 mb-3">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <button type="submit" class="btn-primary w-full justify-center">Update Status</button>
            </form>
        </div>
    </div>
</div>
@endsection
