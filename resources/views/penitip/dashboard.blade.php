@extends('layouts.dashboard')
@section('title', 'Dashboard Penitip')
@section('sidebar') @include('penitip.sidebar') @endsection

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Dashboard Penitip</h1>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <p class="text-sm text-gray-500">Total Produk</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalProducts }}</p>
        <p class="text-xs text-green-600 mt-1">{{ $activeProducts }} aktif</p>
    </div>
    <div class="bg-white rounded-lg shadow-sm p-6">
        <p class="text-sm text-gray-500">Total Terjual</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalItemsSold }} item</p>
    </div>
    <div class="bg-white rounded-lg shadow-sm p-6">
        <p class="text-sm text-gray-500">Total Penjualan</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
        <p class="text-xs text-red-500 mt-1">Komisi: Rp {{ number_format($totalCommission, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-lg shadow-sm p-6">
        <p class="text-sm text-gray-500">Saldo Tersedia</p>
        <p class="text-2xl font-bold text-primary-600 mt-1">Rp {{ number_format($availableBalance, 0, ',', '.') }}</p>
        <a href="{{ route('penitip.withdrawals.create') }}" class="text-xs text-primary-600 hover:text-primary-700 mt-1 inline-block">Tarik dana &rarr;</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="font-bold text-gray-800 mb-4">Ringkasan Keuangan</h3>
        <dl class="space-y-3">
            <div class="flex justify-between"><dt class="text-gray-500">Total Penjualan</dt><dd class="font-medium">Rp {{ number_format($totalSales, 0, ',', '.') }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Potongan Komisi</dt><dd class="font-medium text-red-600">- Rp {{ number_format($totalCommission, 0, ',', '.') }}</dd></div>
            <div class="flex justify-between border-t pt-2"><dt class="text-gray-700 font-medium">Pendapatan Bersih</dt><dd class="font-bold">Rp {{ number_format($netEarnings, 0, ',', '.') }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Sudah Ditarik</dt><dd class="font-medium">Rp {{ number_format($totalWithdrawn, 0, ',', '.') }}</dd></div>
            <div class="flex justify-between border-t pt-2"><dt class="text-gray-700 font-medium">Saldo Tersedia</dt><dd class="font-bold text-primary-600">Rp {{ number_format($availableBalance, 0, ',', '.') }}</dd></div>
        </dl>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-gray-800">Produk Terbaru</h3>
            <a href="{{ route('penitip.products.create') }}" class="btn-primary text-xs">+ Tambah</a>
        </div>
        @forelse($recentProducts as $product)
        <div class="flex items-center justify-between py-2 border-b last:border-0">
            <div>
                <span class="font-medium text-gray-800">{{ $product->name }}</span>
                <span class="text-sm text-gray-500 ml-2">{{ $product->category->name ?? '' }}</span>
            </div>
            <div class="text-right">
                <span class="text-sm font-medium">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                <span class="text-xs text-gray-400 block">Stok: {{ $product->stock }}</span>
            </div>
        </div>
        @empty
        <p class="text-gray-500 text-center py-4">Belum ada produk</p>
        @endforelse
    </div>
</div>
@endsection
