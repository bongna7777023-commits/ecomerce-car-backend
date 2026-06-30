@extends('admin.layout')

@section('content')
    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-8 shadow-sm">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-[#2563EB]">Products</p>
                <h2 class="mt-2 text-3xl font-bold text-[#111827]">Manage Products</h2>
            </div>
            <a class="inline-flex items-center gap-2 rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1D4ED8] hover:shadow-md" href="{{ route('admin.products.create') }}">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                New Product
            </a>
        </div>

        <div class="mt-8 overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b-2 border-[#E5E7EB]">
                        <th class="px-4 py-4 text-sm font-bold text-[#111827]">Image</th>
                        <th class="px-4 py-4 text-sm font-bold text-[#111827]">Name</th>
                        <th class="px-4 py-4 text-sm font-bold text-[#111827]">Category</th>
                        <th class="px-4 py-4 text-sm font-bold text-[#111827]">Price</th>
                        <th class="px-4 py-4 text-sm font-bold text-[#111827]">Stock</th>
                        <th class="px-4 py-4 text-sm font-bold text-[#111827]">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr class="border-b border-[#E5E7EB] hover:bg-gray-50 transition">
                            <td class="px-4 py-5">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-16 w-16 rounded-xl border border-[#E5E7EB] object-cover" />
                                @else
                                    <span class="inline-flex h-16 w-16 items-center justify-center rounded-xl border border-[#E5E7EB] bg-gray-50 text-xs text-[#6B7280]">No img</span>
                                @endif
                            </td>
                            <td class="px-4 py-5">
                                <span class="font-bold text-[#111827]">{{ $product->name }}</span>
                            </td>
                            <td class="px-4 py-5">
                                <span class="inline-flex rounded-lg bg-[#DBEAFE] px-3 py-1 text-xs font-semibold text-[#1D4ED8]">{{ $product->category?->name ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-5">
                                <span class="font-bold text-[#111827]">${{ number_format((float) $product->price, 2) }}</span>
                            </td>
                            <td class="px-4 py-5">
                                @if ($product->stock > 10)
                                    <span class="inline-flex rounded-full bg-[#DCFCE7] px-4 py-1.5 text-xs font-bold text-[#16A34A]">{{ $product->stock }} in stock</span>
                                @elseif ($product->stock > 0)
                                    <span class="inline-flex rounded-full bg-[#FEF3C7] px-4 py-1.5 text-xs font-bold text-[#D97706]">{{ $product->stock }} low stock</span>
                                @else
                                    <span class="inline-flex rounded-full bg-[#FEE2E2] px-4 py-1.5 text-xs font-bold text-[#DC2626]">Out of stock</span>
                                @endif
                            </td>
                            <td class="px-4 py-5">
                                <div class="flex flex-wrap gap-3">
                                    <a class="inline-flex items-center gap-2 rounded-lg border-2 border-[#E5E7EB] bg-white px-4 py-2 text-sm font-semibold text-[#374151] transition hover:bg-gray-50 hover:border-gray-300" href="{{ route('admin.products.edit', $product) }}">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="inline-flex items-center gap-2 rounded-lg border-2 border-[#FECACA] bg-white px-4 py-2 text-sm font-semibold text-[#DC2626] transition hover:bg-[#FEF2F2] hover:border-[#FCA5A5]" type="submit">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-8 text-center text-[#6B7280]" colspan="6">No products yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>
    </div>
@endsection
