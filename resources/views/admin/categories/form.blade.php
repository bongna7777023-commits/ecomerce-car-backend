@extends('admin.layout')

@section('content')
    <div class="max-w-3xl rounded-2xl border border-[#E5E7EB] bg-white p-8 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-widest text-[#2563EB]">{{ $category->exists ? 'Edit category' : 'Create category' }}</p>
        <h2 class="mt-2 text-3xl font-bold text-[#111827]">{{ $category->exists ? $category->name : 'New category' }}</h2>

        <form class="mt-8 space-y-6" method="POST" action="{{ $action }}" enctype="multipart/form-data">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-[#111827]">Name</span>
                <input name="name" value="{{ old('name', $category->name) }}" class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 text-[#111827] outline-none transition focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20" />
            </label>

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-[#111827]">Slug</span>
                <input name="slug" value="{{ old('slug', $category->slug) }}" class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 text-[#111827] outline-none transition focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20" />
            </label>

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-[#111827]">Description</span>
                <textarea name="description" rows="4" class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 text-[#111827] outline-none transition focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20">{{ old('description', $category->description) }}</textarea>
            </label>

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-[#111827]">Image upload</span>
                <input name="image_file" type="file" class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 outline-none file:mr-4 file:rounded-xl file:border-0 file:bg-gray-50 file:px-4 file:py-2 file:text-[#374151]" />
            </label>

            @if ($category->exists && $category->image_url)
                <div class="mt-2">
                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="h-24 w-24 rounded-xl border border-[#E5E7EB] object-cover" />
                    <p class="mt-1 text-xs font-medium text-[#6B7280]">Current image</p>
                </div>
            @endif

            <label class="flex items-center gap-3 text-sm font-medium text-[#374151]">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true)) class="h-4 w-4 rounded border-[#E5E7EB] bg-white text-[#2563EB] focus:ring-[#2563EB]" />
                Active
            </label>

            <button class="rounded-xl bg-[#2563EB] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#1D4ED8] hover:shadow-md" type="submit">Save Category</button>
        </form>
    </div
@endsection
