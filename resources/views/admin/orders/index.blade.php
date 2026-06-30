@extends('admin.layout')

@section('content')
    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-8 shadow-sm">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-[#2563EB]">Orders</p>
            <h2 class="mt-2 text-3xl font-bold text-[#111827]">All Orders</h2>
        </div>

        <div class="mt-8 overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b-2 border-[#E5E7EB]">
                        <th class="px-4 py-4 text-sm font-bold text-[#111827]">Order</th>
                        <th class="px-4 py-4 text-sm font-bold text-[#111827]">Customer</th>
                        <th class="px-4 py-4 text-sm font-bold text-[#111827]">Status</th>
                        <th class="px-4 py-4 text-sm font-bold text-[#111827]">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr class="border-b border-[#E5E7EB] hover:bg-gray-50 transition">
                            <td class="px-4 py-5">
                                <a class="font-bold text-[#2563EB] hover:text-[#1D4ED8] hover:underline" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a>
                            </td>
                            <td class="px-4 py-5 text-[#374151] flex items-center gap-3">
                                @php $firstItem = $order->items->first() @endphp
                                @if ($firstItem?->product?->image_url)
                                    <img src="{{ $firstItem->product->image_url }}" alt="{{ $firstItem->product->name }}" class="h-12 w-12 rounded-xl border border-[#E5E7EB] object-cover" />
                                @else
                                    <div class="h-12 w-12 rounded-xl bg-gray-100 border border-[#E5E7EB]"></div>
                                @endif
                                <span>{{ $order->user->name ?? 'Guest' }}</span>
                            </td>
                            <td class="px-4 py-5">
                                <span class="inline-flex rounded-full bg-[#DBEAFE] px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-[#1D4ED8]">{{ $order->status }}</span>
                            </td>
                            <td class="px-4 py-5">
                                <span class="font-bold text-[#111827]">${{ number_format((float) $order->total, 2) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-8 text-center text-[#6B7280]" colspan="4">No orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>
@endsection
