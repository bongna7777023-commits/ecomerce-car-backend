<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->query('per_page', 10), 50);

        return response()->json(
            $request->user()->cartItems()->with('product.category')->latest()->paginate($perPage)
        );
    }

    public function store(Request $request, Product $product): JsonResponse
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $quantity = $data['quantity'] ?? 1;
        $existingItem = $request->user()->cartItems()->where('product_id', $product->id)->first();

        if ($existingItem) {
            $quantity = $existingItem->quantity + $quantity;
        }

        if ($quantity > $product->stock) {
            return response()->json([
                'message' => 'Cannot add more than available stock.',
            ], 422);
        }

        $item = $request->user()->cartItems()->updateOrCreate(
            ['product_id' => $product->id],
            ['quantity' => $quantity]
        );

        return response()->json([
            'message' => 'Added to cart.',
            'data' => $item->load('product.category'),
        ], 201);
    }

    public function update(Request $request, CartItem $cartItem): JsonResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cartItem->load('product');

        if ($data['quantity'] > $cartItem->product->stock) {
            return response()->json([
                'message' => 'Cannot exceed available stock.',
            ], 422);
        }

        $cartItem->update($data);

        return response()->json([
            'message' => 'Cart updated.',
            'data' => $cartItem->load('product.category'),
        ]);
    }

    public function destroy(Request $request, CartItem $cartItem): JsonResponse
    {
        abort_unless($cartItem->user_id === $request->user()->id, 403);

        $cartItem->delete();

        return response()->json(['message' => 'Cart item removed.']);
    }

    public function clear(Request $request): JsonResponse
    {
        $request->user()->cartItems()->delete();

        return response()->json(['message' => 'Cart cleared.']);
    }
}
