@extends('admin.layout')

@section('content')
    <div class="space-y-6">
        <div class="rounded-[32px] border border-white/10 bg-white/6 p-6 shadow-[0_24px_60px_rgba(2,6,23,0.24)] backdrop-blur-xl">
            <p class="text-xs uppercase tracking-[0.35em] text-amber-300/80">Order detail</p>
            <div class="mt-3 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h2 class="text-3xl font-semibold">{{ $order->order_number }}</h2>
                    <p class="mt-2 text-slate-300">Customer: {{ $order->name }} | {{ $order->email }}</p>
                    <p class="text-slate-300">Address: {{ $order->address }}</p>
                </div>
                <span class="inline-flex w-fit rounded-full bg-white/10 px-3 py-1 text-xs uppercase tracking-[0.2em] text-slate-200">{{ $order->status }}</span>
            </div>
        </div>

        <div class="rounded-[32px] border border-white/10 bg-white/6 p-6 shadow-[0_24px_60px_rgba(2,6,23,0.24)] backdrop-blur-xl">
            <h3 class="text-xl font-semibold">Items</h3>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-slate-400">
                        <tr class="border-b border-white/10">
                            <th class="py-3">Product</th>
                            <th class="py-3">Price</th>
                            <th class="py-3">Qty</th>
                            <th class="py-3">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr class="border-b border-white/5 hover:bg-white/5">
                                <td class="py-4 font-medium text-white">{{ $item->name }}</td>
                                <td class="py-4 text-slate-300">${{ number_format((float) $item->price, 2) }}</td>
                                <td class="py-4 text-slate-300">{{ $item->quantity }}</td>
                                <td class="py-4 text-slate-200">${{ number_format((float) $item->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
