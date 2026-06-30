@extends('admin.layout')

@section('content')
    <div class="space-y-6">
        <section class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-8 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-widest text-[#2563EB]">Dashboard</p>
                <h2 class="mt-4 text-4xl font-bold text-[#111827]">Store Overview</h2>
                <p class="mt-4 max-w-2xl text-base text-[#6B7280] leading-relaxed">Track your inventory and the latest order activity from one place. Monitor your sales at a glance.</p>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                @foreach ($stats as $stat)
                    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-sm">
                        <p class="text-sm font-semibold text-[#6B7280]">{{ $stat['label'] }}</p>
                        <p class="mt-3 text-4xl font-bold text-[#111827]">{{ $stat['value'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="rounded-2xl border border-[#E5E7EB] bg-white p-8 shadow-sm">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#6B7280]">Orders</p>
                    <h3 class="mt-2 text-2xl font-bold text-[#111827]">Recent Orders</h3>
                </div>
                <p class="text-sm text-[#6B7280]">Most recent customer activity and totals.</p>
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
                        @forelse ($recentOrders as $order)
                            <tr class="border-b border-[#E5E7EB] hover:bg-gray-50 transition">
                                <td class="px-4 py-5">
                                    <span class="font-bold text-[#111827]">{{ $order->order_number }}</span>
                                </td>
                                <td class="px-4 py-5 text-[#374151]">{{ $order->user->name ?? 'Guest' }}</td>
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
        </div>
    </div>
@endsection
