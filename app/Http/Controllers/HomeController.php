<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('status', 'active')
            ->where('stock', '>', 0)
            ->with(['penitip', 'category'])
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::withCount(['products' => function ($query) {
            $query->where('status', 'active')->where('stock', '>', 0);
        }])->get();

        return view('home', compact('featuredProducts', 'categories'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}
