@extends('layouts.dashboard')
@section('title', 'Riwayat Penarikan')
@section('sidebar') @include('penitip.sidebar') @endsection

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Riwayat Penarikan Dana</h1>
    <a href="{{ route('penitip.withdrawals.create') }}" class="btn-primary">+ Ajukan Penarikan</a>
</div>

<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catatan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($withdrawals as $withdrawal)
            <tr>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $withdrawal->created_at->format('d M Y, H:i') }}</td>
                <td class="px-6 py-4 font-medium">Rp {{ number_format($withdrawal->net_amount, 0, ',', '.') }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        {{ $withdrawal->status == 'approved' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $withdrawal->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $withdrawal->status == 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                        {{ ucfirst($withdrawal->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $withdrawal->notes ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada riwayat penarikan</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $withdrawals->links() }}</div>
@endsection
