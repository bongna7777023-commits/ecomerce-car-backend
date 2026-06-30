@extends('admin.layout')

@section('content')
    <div class="max-w-4xl rounded-2xl border border-[#E5E7EB] bg-white p-8 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-widest text-[#2563EB]">{{ $product->exists ? 'Edit product' : 'Create product' }}</p>
        <h2 class="mt-2 text-3xl font-bold text-[#111827]">{{ $product->exists ? $product->name : 'New product' }}</h2>

        <form class="mt-8 space-y-6" method="POST" action="{{ $action }}" enctype="multipart/form-data">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-[#111827]">Category</span>
                <select name="category_id" class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 text-[#111827] outline-none transition focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20">
                    <option value="">Select category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>

            <div class="grid gap-6 md:grid-cols-2">
                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-[#111827]">Name</span>
                    <input name="name" value="{{ old('name', $product->name) }}" class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 text-[#111827] outline-none transition focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20" />
                </label>
                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-[#111827]">Slug</span>
                    <input name="slug" value="{{ old('slug', $product->slug) }}" class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 text-[#111827] outline-none transition focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20" />
                </label>
            </div>

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-[#111827]">Short description</span>
                <input name="short_description" value="{{ old('short_description', $product->short_description) }}" class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 text-[#111827] outline-none transition focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20" />
            </label>

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-[#111827]">Description</span>
                <textarea name="description" rows="5" class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 text-[#111827] outline-none transition focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20">{{ old('description', $product->description) }}</textarea>
            </label>

            <div class="grid gap-6 md:grid-cols-3">
                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-[#111827]">Price</span>
                    <input name="price" type="number" step="0.01" value="{{ old('price', $product->price) }}" class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 text-[#111827] outline-none transition focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20" />
                </label>
                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-[#111827]">Sale price</span>
                    <input name="sale_price" type="number" step="0.01" value="{{ old('sale_price', $product->sale_price) }}" class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 text-[#111827] outline-none transition focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20" />
                </label>
                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-[#111827]">Stock</span>
                    <input name="stock" type="number" value="{{ old('stock', $product->stock ?? 0) }}" class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 text-[#111827] outline-none transition focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20" />
                </label>
            </div>

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-[#111827]">Image upload</span>
                <input name="image_file" type="file" class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 outline-none file:mr-4 file:rounded-xl file:border-0 file:bg-gray-50 file:px-4 file:py-2 file:text-[#374151]" />
            </label>

            @if ($product->exists && $product->image_url)
                <div class="mt-2">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-24 w-24 rounded-xl border border-[#E5E7EB] object-cover" />
                    <p class="mt-1 text-xs font-medium text-[#6B7280]">Current image</p>
                </div>
            @endif

            <div class="flex items-center gap-6">
                <label class="flex items-center gap-3 text-sm font-medium text-[#374151]">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false)) class="h-4 w-4 rounded border-[#E5E7EB] bg-white text-[#2563EB] focus:ring-[#2563EB]" />
                    Featured
                </label>
                <label class="flex items-center gap-3 text-sm font-medium text-[#374151]">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true)) class="h-4 w-4 rounded border-[#E5E7EB] bg-white text-[#2563EB] focus:ring-[#2563EB]" />
                    Active
                </label>
            </div>

            <button class="rounded-xl bg-[#2563EB] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#1D4ED8] hover:shadow-md" type="submit">Save Product</button>
        </form>
    </div>
@endsection
