<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\TelegramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string'],
            'shipping_fee' => ['nullable', 'numeric', 'min:0'],
        ]);

        $user = $request->user();
        $cartItems = $user->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Your cart is empty.'], 422);
        }

        $shippingFee = (float) ($data['shipping_fee'] ?? 0);

        try {
            $order = DB::transaction(function () use ($user, $cartItems, $data, $shippingFee): Order {
            $subtotal = $cartItems->sum(fn ($item) => (float) $item->product->price * $item->quantity);

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-'.Str::upper(Str::random(10)),
                'status' => 'pending',
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'],
                'city' => $data['city'] ?? null,
                'country' => $data['country'] ?? null,
                'notes' => $data['notes'] ?? null,
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total' => $subtotal + $shippingFee,
            ]);

            foreach ($cartItems as $item) {
                if ($item->product->stock <= 0) {
                    throw new \Exception("Product '{$item->product->name}' is out of stock.");
                }

                if ($item->quantity > $item->product->stock) {
                    throw new \Exception("Product '{$item->product->name}' only has {$item->product->stock} item(s) left.");
                }

                $order->items()->create([
                    'product_id' => $item->product_id,
                    'name' => $item->product->name,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'total' => (float) $item->product->price * $item->quantity,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            $user->cartItems()->delete();

            return $order->load('items.product.category');
        });
        } catch (\Exception $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }

        app(TelegramService::class)->sendOrderNotification([
            'orderNumber' => $order->order_number,
            'name' => $order->name,
            'email' => $order->email,
            'phone' => $order->phone,
            'items' => $order->items->map(fn ($i) => [
                'name' => $i->name,
                'quantity' => $i->quantity,
                'total' => $i->total,
            ])->toArray(),
            'subtotal' => $order->subtotal,
            'shippingFee' => $order->shipping_fee,
            'total' => $order->total,
            'address' => $order->address,
        ]);

        return response()->json([
            'message' => 'Order created successfully.',
            'data' => $order,
        ], 201);
    }
}
