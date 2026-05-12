<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\product;
use App\Models\category;
use App\Models\brand;

class ProductController extends Controller
{
    public function index()
    {
        $category = category::all();
        $brand    = brand::all();
        $products = product::with(['category', 'brand'])->get();

        return view('products.index', compact('products', 'category', 'brand'));
    }

    public function create()
    {
        $categories = category::all();
        $brands     = brand::all();
        return view('products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name'  => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,category_id',
            'brand_id'      => 'required|exists:brands,brand_id',
            'product_price' => 'required|numeric|min:0',
            'product_stock' => 'required|integer|min:0',
            'product_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['product_name', 'category_id', 'brand_id', 'product_price', 'product_stock']);

        if ($request->hasFile('product_image')) {
            $data['product_image'] = $request->file('product_image')->store('products', 'public');
        }

        product::create($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $product = product::with(['category', 'brand'])->findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function edit(string $id)
    {
        $product    = product::findOrFail($id);
        $categories = category::all();
        $brands     = brand::all();
        return view('products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, string $id)
    {
        $product = product::findOrFail($id);

        $request->validate([
            'product_name'  => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,category_id',
            'brand_id'      => 'required|exists:brands,brand_id',
            'product_price' => 'required|numeric|min:0',
            'product_stock' => 'required|integer|min:0',
            'product_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->only(['product_name', 'category_id', 'brand_id', 'product_price', 'product_stock']);

        if ($request->hasFile('product_image')) {
            if ($product->product_image) {
                Storage::disk('public')->delete($product->product_image);
            }
            $data['product_image'] = $request->file('product_image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $product = product::findOrFail($id);

        if ($product->product_image) {
            Storage::disk('public')->delete($product->product_image);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }
}
