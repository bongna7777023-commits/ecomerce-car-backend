<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $request->user()->wishlistItems()->with('product.category')->latest()->get(),
        ]);
    }

    public function store(Request $request, Product $product): JsonResponse
    {
        $item = $request->user()->wishlistItems()->firstOrCreate([
            'product_id' => $product->id,
        ]);

        return response()->json([
            'message' => 'Added to wishlist.',
            'data' => $item->load('product.category'),
        ], 201);
    }

    public function destroy(Request $request, Product $product): JsonResponse
    {
        $request->user()->wishlistItems()->where('product_id', $product->id)->delete();

        return response()->json(['message' => 'Removed from wishlist.']);
    }
}
