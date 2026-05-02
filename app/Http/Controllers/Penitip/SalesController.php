<?php

namespace App\Http\Controllers\Penitip;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;

class SalesController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $productIds = $user->products()->pluck('id');

        $salesItems = OrderItem::whereIn('product_id', $productIds)
            ->with(['product', 'order.customer'])
            ->whereHas('order')
            ->latest()
            ->paginate(15);

        return view('penitip.sales.index', compact('salesItems'));
    }
}
