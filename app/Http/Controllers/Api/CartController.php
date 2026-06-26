<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            $request->user()->carts()->with('product')->get()
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'integer|min:1',
        ]);

        $cart = Cart::updateOrCreate(
            ['user_id' => $request->user()->id, 'product_id' => $request->product_id],
            ['quantity' => $request->quantity ?? 1]
        );

        return response()->json($cart->load('product'), 201);
    }

    public function update(Request $request, Cart $cart)
    {
        abort_if($cart->user_id !== $request->user()->id, 403);
        $request->validate(['quantity' => 'required|integer|min:1']);
        $cart->update(['quantity' => $request->quantity]);
        return response()->json($cart->load('product'));
    }

    public function destroy(Request $request, Cart $cart)
    {
        abort_if($cart->user_id !== $request->user()->id, 403);
        $cart->delete();
        return response()->json(['message' => 'Removed from cart.']);
    }
}
