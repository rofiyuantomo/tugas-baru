<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    public function index()
    {
        $withdrawals = Withdrawal::with('penitip')->latest()->paginate(15);
        return view('admin.withdrawals.index', compact('withdrawals'));
    }

    public function updateStatus(Request $request, Withdrawal $withdrawal)
    {
        $request->validate([
            'status' => ['required', 'in:approved,rejected'],
        ]);

        $withdrawal->update(['status' => $request->status]);

        return back()->with('success', 'Status penarikan berhasil diperbarui!');
    }
}
