<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function categories(): JsonResponse
    {
        return response()->json([
            'data' => Category::query()
                ->where('is_active', true)
                ->withCount('products')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function products(Request $request): JsonResponse
    {
        $products = Product::query()
            ->with('category')
            ->when($request->string('search')->toString(), function ($query, $search): void {
                $query->where(function ($builder) use ($search): void {
                    $builder->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%");
                });
            })
            ->when($request->string('category')->toString(), function ($query, $slug): void {
                $query->whereHas('category', function ($categoryQuery) use ($slug): void {
                    $categoryQuery->where('slug', $slug);
                });
            })
            ->when($request->boolean('featured'), fn ($query) => $query->where('is_featured', true))
            ->where('is_active', true)
            ->latest()
            ->paginate((int) $request->integer('per_page', 12));

        return response()->json($products);
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'data' => $product->load(['category', 'reviews.user']),
        ]);
    }

    public function storefront(): JsonResponse
    {
        return response()->json([
            'brand' => [
                'name' => config('app.name', 'SuperCar Store'),
                'title' => 'Discover the world\'s most extraordinary supercars',
                'subtitle' => 'From Ferrari to Lamborghini, Porsche to Bugatti — explore, curate, and acquire the finest automotive engineering ever created.',
            ],
            'featuredCategories' => Category::query()->where('is_active', true)->take(6)->get(),
            'featuredProducts' => Product::query()->with('category')->where('is_active', true)->where('is_featured', true)->take(8)->get(),
        ]);
    }
}
