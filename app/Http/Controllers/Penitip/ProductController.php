<?php

namespace App\Http\Controllers\Penitip;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = auth()->user()->products()
            ->with('category')
            ->latest()
            ->paginate(15);

        return view('penitip.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('penitip.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $data = $request->except('image');
        $data['penitip_id'] = auth()->id();
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(5);
        $data['initial_stock'] = $request->stock;
        $data['commission_rate'] = 10.00;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('penitip.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        if ($product->penitip_id !== auth()->id()) {
            abort(403);
        }

        $categories = Category::all();
        return view('penitip.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->penitip_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('penitip.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        if ($product->penitip_id !== auth()->id()) {
            abort(403);
        }

        $product->delete();

        return redirect()->route('penitip.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
