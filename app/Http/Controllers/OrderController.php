<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()->orderBy('order_date', 'desc')->get();

        return view('orders.index', ['orders' => $orders]);
    }

    public function create()
    {
        $cart = Auth::user()->shoppingCart;

        if ($cart->products->isEmpty()) {
            return redirect('/cart')->with('error', "Your cart doesn't contain any items.");
        }

        return view('orders.checkout');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'street' => 'required|max:100',
            'city' => 'required|max:50',
            'state' => 'required|max:50',
            'zip' => 'required|max:10',
            'payment_method' => 'required|max:50|in:credit_card,paypal,bank_transfer',
        ]);

        $cart = Auth::user()->shoppingCart;
        $products = $cart->products;

        if ($products->isEmpty()) {
            return redirect('/cart')->with('error', "Your cart doesn't contain any items.");
        }

        $total = 0;
        foreach ($products as $product) {
            $total += $product->price * $product->pivot->quantity;
        }

        if ($total >= 100) {
            $validated['shipping_cost'] = 0;
        } else {
            $validated['shipping_cost'] = 5.99;
        }

        $validated['user_id'] = Auth::user()->user_id;

        $order = DB::transaction(function () use ($validated, $products, $cart) {
            $order = Order::create($validated);

            foreach ($products as $product) {
                $order->products()->attach($product->product_id, [
                    'quantity' => $product->pivot->quantity,
                    'unit_price' => $product->price,
                ]);
            }

            $cart->products()->detach();

            return $order;
        });

        return redirect('/orders')->with('success', 'Thank you! Your order #'.$order->order_id.' has been placed.');
    }
}
