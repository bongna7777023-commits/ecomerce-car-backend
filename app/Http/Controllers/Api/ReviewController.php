<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Product $product): JsonResponse
    {
        return response()->json([
            'data' => $product->reviews()->with('user')->latest()->get(),
        ]);
    }

    public function store(Request $request, Product $product): JsonResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:3'],
        ]);

        $review = $request->user()->reviews()->updateOrCreate(
            ['product_id' => $product->id],
            [
                'rating' => $data['rating'],
                'comment' => $data['comment'],
            ]
        );

        return response()->json([
            'message' => 'Review saved.',
            'data' => $review->load('user'),
        ], 201);
    }
}
