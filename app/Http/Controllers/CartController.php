<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function add(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);
        $quantity = $validated['quantity'];

        $product = Product::findOrFail($id);

        $cart = Auth::user()->shoppingCart;
        $item = $cart->products()->find($id);

        if ($item) {
            $cart->products()->updateExistingPivot($id, ['quantity' => $item->pivot->quantity + $quantity]);
        } else {
            $cart->products()->attach($id, ['quantity' => $quantity]);
        }

        return back()->with('success', $product->item_name.' was added to your cart.');
    }

    public function index()
    {
        $cart = Auth::user()->shoppingCart;
        $products = $cart->products;

        $total = 0;
        foreach ($products as $product) {
            $total += $product->price * $product->pivot->quantity;
        }

        return view('cart.index', ['products' => $products, 'total' => $total]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);
        $quantity = $validated['quantity'];
        $cart = Auth::user()->shoppingCart;
        $cart->products()->updateExistingPivot($id, ['quantity' => $quantity]);

        return back()->with('success', 'Quantity updated.');
    }

    public function remove($id)
    {

        $cart = Auth::user()->shoppingCart;
        $cart->products()->detach($id);

        return back()->with('success', 'Product removed.');
    }
}
