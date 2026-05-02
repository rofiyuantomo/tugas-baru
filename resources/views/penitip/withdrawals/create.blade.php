@extends('layouts.dashboard')
@section('title', 'Ajukan Penarikan')
@section('sidebar') @include('penitip.sidebar') @endsection

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Ajukan Penarikan Dana</h1>
    <a href="{{ route('penitip.withdrawals.index') }}" class="btn-secondary">&larr; Kembali</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="font-bold text-gray-800 mb-4">Ringkasan Keuangan</h3>
        <dl class="space-y-3">
            <div class="flex justify-between"><dt class="text-gray-500">Total Penjualan</dt><dd class="font-medium">Rp {{ number_format($totalSales, 0, ',', '.') }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Potongan Komisi</dt><dd class="font-medium text-red-600">- Rp {{ number_format($totalCommission, 0, ',', '.') }}</dd></div>
            <div class="flex justify-between border-t pt-2"><dt class="font-medium">Pendapatan Bersih</dt><dd class="font-bold">Rp {{ number_format($netEarnings, 0, ',', '.') }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Sudah Ditarik</dt><dd class="font-medium">Rp {{ number_format($totalWithdrawn, 0, ',', '.') }}</dd></div>
            <div class="flex justify-between border-t pt-2 text-lg"><dt class="font-bold text-primary-600">Saldo Tersedia</dt><dd class="font-bold text-primary-600">Rp {{ number_format($availableBalance, 0, ',', '.') }}</dd></div>
        </dl>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="font-bold text-gray-800 mb-4">Form Penarikan</h3>
        @if($availableBalance > 0)
        <form method="POST" action="{{ route('penitip.withdrawals.store') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700">Jumlah Penarikan (Rp)</label>
                <input type="number" name="amount" value="{{ old('amount') }}" min="1000" max="{{ $availableBalance }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 @error('amount') border-red-500 @enderror">
                <p class="mt-1 text-xs text-gray-500">Minimum: Rp 1.000 | Maksimum: Rp {{ number_format($availableBalance, 0, ',', '.') }}</p>
                @error('amount')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Catatan (opsional)</label>
                <textarea name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('notes') }}</textarea>
            </div>
            <button type="submit" class="btn-primary w-full justify-center">Ajukan Penarikan</button>
        </form>
        @else
        <div class="text-center py-8">
            <span class="text-4xl block mb-4">💰</span>
            <p class="text-gray-500">Saldo Anda belum tersedia untuk penarikan.</p>
        </div>
        @endif
    </div>
</div>
@endsection
