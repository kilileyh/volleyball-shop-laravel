<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('admin.products.index', ['products' => $products]);
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'required|unique:products,sku|max:100',
            'item_name' => 'required|max:100',
            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'image' => 'required|max:255',
            'brand' => 'required|max:50',
            'court_type' => 'required|max:20|in:outdoor,indoor',
            'color' => 'required|max:20',
        ]);
        Product::create($validated);

        return redirect('/admin/products');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('admin.products.edit', ['product' => $product]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'sku' => 'required|max:100|unique:products,sku,'.$id.',product_id',
            'item_name' => 'required|max:100',
            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'image' => 'required|max:255',
            'brand' => 'required|max:50',
            'court_type' => 'required|max:20|in:outdoor,indoor',
            'color' => 'required|max:20',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validated);

        return redirect('/admin/products');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->orders()->exists()) {
            return redirect('/admin/products')->with('error', 'The product has already been ordered and cannot be deleted.');
        }

        $product->delete();

        return redirect('/admin/products')->with('success', 'The product was successfully deleted.');
    }
}
