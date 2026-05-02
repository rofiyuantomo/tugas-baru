<?php

namespace App\Http\Controllers\Penitip;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Withdrawal;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalProducts = $user->products()->count();
        $activeProducts = $user->products()->where('status', 'active')->count();

        $productIds = $user->products()->pluck('id');

        $totalItemsSold = OrderItem::whereIn('product_id', $productIds)
            ->whereHas('order', fn($q) => $q->where('payment_status', 'paid'))
            ->sum('quantity');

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

        $recentProducts = $user->products()
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('penitip.dashboard', compact(
            'totalProducts',
            'activeProducts',
            'totalItemsSold',
            'totalSales',
            'totalCommission',
            'netEarnings',
            'totalWithdrawn',
            'availableBalance',
            'recentProducts'
        ));
    }
}
