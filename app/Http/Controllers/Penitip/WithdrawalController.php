<?php

namespace App\Http\Controllers\Penitip;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Withdrawal;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    public function index()
    {
        $withdrawals = auth()->user()->withdrawals()->latest()->paginate(15);
        return view('penitip.withdrawals.index', compact('withdrawals'));
    }

    public function create()
    {
        $user = auth()->user();
        $productIds = $user->products()->pluck('id');

        $totalSales = OrderItem::whereIn('product_id', $productIds)
            ->whereHas('order', fn($q) => $q->where('payment_status', 'paid'))
            ->sum('subtotal');

        $totalCommission = 0;
        foreach ($user->products as $product) {
            $soldItems = OrderItem::where('product_id', $product->id)
                ->whereHas('order', fn($q) => $q->where('payment_status', 'paid'))
                ->sum('subtotal');
            $totalCommission += $soldItems * ($product->commission_rate / 100);
        }

        $netEarnings = $totalSales - $totalCommission;

        $totalWithdrawn = $user->withdrawals()
            ->where('status', 'approved')
            ->sum('net_amount');

        $availableBalance = $netEarnings - $totalWithdrawn;

        return view('penitip.withdrawals.create', compact(
            'totalSales',
            'totalCommission',
            'netEarnings',
            'totalWithdrawn',
            'availableBalance'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => ['required', 'numeric', 'min:1000'],
            'notes' => ['nullable', 'string'],
        ]);

        $user = auth()->user();
        $productIds = $user->products()->pluck('id');

        $totalSales = OrderItem::whereIn('product_id', $productIds)
            ->whereHas('order', fn($q) => $q->where('payment_status', 'paid'))
            ->sum('subtotal');

        $totalCommission = 0;
        foreach ($user->products as $product) {
            $soldItems = OrderItem::where('product_id', $product->id)
                ->whereHas('order', fn($q) => $q->where('payment_status', 'paid'))
                ->sum('subtotal');
            $totalCommission += $soldItems * ($product->commission_rate / 100);
        }

        $netEarnings = $totalSales - $totalCommission;

        $totalWithdrawn = $user->withdrawals()
            ->where('status', 'approved')
            ->sum('net_amount');

        $availableBalance = $netEarnings - $totalWithdrawn;

        if ($request->amount > $availableBalance) {
            return back()->with('error', 'Jumlah penarikan melebihi saldo tersedia.');
        }

        $commissionRate = $totalSales > 0 ? ($totalCommission / $totalSales * 100) : 0;
        $commissionOnAmount = $request->amount * ($commissionRate / 100);

        Withdrawal::create([
            'penitip_id' => $user->id,
            'amount' => $request->amount,
            'commission' => 0,
            'net_amount' => $request->amount,
            'notes' => $request->notes,
        ]);

        return redirect()->route('penitip.withdrawals.index')
            ->with('success', 'Pengajuan penarikan berhasil!');
    }
}
