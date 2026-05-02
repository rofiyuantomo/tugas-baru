@extends('layouts.dashboard')
@section('title', 'Kelola Penarikan')
@section('sidebar') @include('admin.sidebar') @endsection

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Kelola Penarikan Dana</h1>

<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Penitip</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catatan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($withdrawals as $withdrawal)
            <tr>
                <td class="px-6 py-4 font-medium text-gray-800">{{ $withdrawal->penitip->name }}</td>
                <td class="px-6 py-4 font-medium">Rp {{ number_format($withdrawal->net_amount, 0, ',', '.') }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs font-medium
                        {{ $withdrawal->status == 'approved' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $withdrawal->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $withdrawal->status == 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                        {{ ucfirst($withdrawal->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $withdrawal->created_at->format('d M Y') }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $withdrawal->notes ?? '-' }}</td>
                <td class="px-6 py-4">
                    @if($withdrawal->status == 'pending')
                    <div class="flex items-center space-x-2">
                        <form method="POST" action="{{ route('admin.withdrawals.updateStatus', $withdrawal) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="text-green-600 hover:text-green-700 text-sm font-medium">Setuju</button>
                        </form>
                        <form method="POST" action="{{ route('admin.withdrawals.updateStatus', $withdrawal) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium">Tolak</button>
                        </form>
                    </div>
                    @else
                        <span class="text-sm text-gray-400">-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada penarikan</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $withdrawals->links() }}</div>
@endsection
