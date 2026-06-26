<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            $request->user()->wishlists()->with('product.category')->get()
        );
    }

    public function store(Request $request)
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $item = Wishlist::firstOrCreate([
            'user_id' => $request->user()->id,
            'product_id' => $request->product_id,
        ]);

        return response()->json($item->load('product'), 201);
    }

    public function destroy(Request $request, $productId)
    {
        $request->user()->wishlists()->where('product_id', $productId)->delete();
        return response()->json(['message' => 'Removed from wishlist.']);
    }
}
