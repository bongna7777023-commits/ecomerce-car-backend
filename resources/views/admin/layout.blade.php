<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SuperCar') }} Admin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-[#F8FAFC] text-gray-900">
    <div class="min-h-screen bg-[#F8FAFC]">
        <div class="mx-auto flex min-h-screen max-w-7xl gap-6 p-6">
            <aside class="w-full max-w-[300px] rounded-2xl border border-[#E5E7EB] bg-white p-6 shadow-sm">
                <div class="mb-8">
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#2563EB]">Admin Panel</p>
                    <h1 class="mt-3 text-2xl font-bold text-[#111827]">{{ config('app.name', 'SuperCar') }}</h1>
                    <p class="mt-2 text-sm text-[#6B7280] leading-relaxed">Manage your store inventory and orders</p>
                </div>

                <nav class="space-y-2">
                    <a class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition hover:bg-gray-50 {{ request()->routeIs('admin.dashboard') ? 'bg-[#2563EB] text-white shadow-md' : 'text-[#374151]' }}" href="{{ route('admin.dashboard') }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    <a class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition hover:bg-gray-50 {{ request()->routeIs('admin.categories.*') ? 'bg-[#2563EB] text-white shadow-md' : 'text-[#374151]' }}" href="{{ route('admin.categories.index') }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <span>Categories</span>
                    </a>
                    <a class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition hover:bg-gray-50 {{ request()->routeIs('admin.products.*') ? 'bg-[#2563EB] text-white shadow-md' : 'text-[#374151]' }}" href="{{ route('admin.products.index') }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span>Products</span>
                    </a>
                    <a class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition hover:bg-gray-50 {{ request()->routeIs('admin.orders.*') ? 'bg-[#2563EB] text-white shadow-md' : 'text-[#374151]' }}" href="{{ route('admin.orders.index') }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                        <span>Orders</span>
                    </a>
                    <a class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition hover:bg-gray-50 {{ request()->routeIs('admin.users.*') ? 'bg-[#2563EB] text-white shadow-md' : 'text-[#374151]' }}" href="{{ route('admin.users.index') }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Users</span>
                    </a>
                </nav>

                <div class="mt-8 rounded-xl border border-[#E5E7EB] bg-gray-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#2563EB] mb-3">Admin Access</p>
                    <div class="space-y-1 text-sm">
                        <p class="text-[#111827] font-medium">admin@example.com</p>
                        <p class="text-[#111827] font-medium">admin@123</p>
                    </div>
                </div>

                <form class="mt-6" method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 text-sm font-semibold text-[#374151] transition hover:bg-gray-50 hover:border-gray-300" type="submit">
                        Logout
                    </button>
                </form>
            </aside>

            <main class="min-w-0 flex-1 space-y-6">
                @if (session('status'))
                    <div class="rounded-xl border border-green-200 bg-green-50 px-6 py-4 text-sm font-medium text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="rounded-2xl border border-[#E5E7EB] bg-white px-8 py-6 shadow-sm">
                    <div class="flex flex-col gap-2 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-[#6B7280]">Administration</p>
                            <h2 class="mt-2 text-2xl font-bold text-[#111827]">{{ request()->routeIs('admin.dashboard') ? 'Dashboard' : 'Management' }}</h2>
                        </div>
                    </div>
                </div>

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
