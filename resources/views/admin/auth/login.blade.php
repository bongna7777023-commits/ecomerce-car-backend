<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SuperCar — Admin Login</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="grid min-h-screen place-items-center bg-[#F8FAFC] px-4 text-gray-900">
    <div class="relative w-full max-w-5xl overflow-hidden rounded-2xl border border-[#E5E7EB] bg-white shadow-sm lg:grid lg:grid-cols-[1.05fr_0.95fr]">
        <div class="p-8 lg:p-12">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#2563EB]">Admin Access</p>
            <h1 class="mt-3 text-4xl font-bold text-[#111827]">SuperCar Admin Panel</h1>
            <p class="mt-4 max-w-xl text-base leading-relaxed text-[#6B7280]">Manage your inventory, customer orders, and store operations from one focused workspace.</p>

            <div class="mt-8 grid gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-[#E5E7EB] bg-gray-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#6B7280]">Panel</p>
                    <p class="mt-2 text-xl font-bold text-[#111827]">Dashboard</p>
                    <p class="mt-1 text-sm text-[#6B7280]">Overview at a glance</p>
                </div>
                <div class="rounded-xl border border-[#E5E7EB] bg-gray-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#6B7280]">Access</p>
                    <p class="mt-2 text-xl font-bold text-[#111827]">Secure</p>
                    <p class="mt-1 text-sm text-[#6B7280]">Protected admin entry</p>
                </div>
                <div class="rounded-xl border border-[#E5E7EB] bg-gray-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-widest text-[#6B7280]">Seeded</p>
                    <p class="mt-2 text-xl font-bold text-[#111827]">Ready</p>
                    <p class="mt-1 text-sm text-[#6B7280]">Use the created admin account</p>
                </div>
            </div>
        </div>

        <div class="border-t border-[#E5E7EB] bg-gray-50 p-8 lg:border-l lg:border-t-0 lg:p-12">
            <div class="rounded-2xl border border-[#E5E7EB] bg-white p-8">
                <p class="text-xs font-semibold uppercase tracking-widest text-[#2563EB]">Admin Login</p>
                <p class="mt-3 text-sm text-[#6B7280]">Seeded account: <span class="font-bold text-[#111827]">admin@example.com</span> / <span class="font-bold text-[#111827]">admin123</span>.</p>

                <form class="mt-8 space-y-5" method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <label class="block">
                <span class="mb-2 block text-sm font-bold text-[#111827]">Email</span>
                <input name="email" type="email" value="{{ old('email', request('email')) }}" class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 text-[#111827] outline-none transition focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20" />
                @error('email')
                    <span class="mt-1 block text-sm font-semibold text-[#DC2626]">{{ $message }}</span>
                @enderror
            </label>

            <label class="block">
                <span class="mb-2 block text-sm font-bold text-[#111827]">Password</span>
                <input name="password" type="password" class="w-full rounded-xl border-2 border-[#E5E7EB] bg-white px-4 py-3 text-[#111827] outline-none transition focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20" />
                @error('password')
                    <span class="mt-1 block text-sm font-semibold text-[#DC2626]">{{ $message }}</span>
                @enderror
            </label>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-[#E5E7EB] bg-white text-[#2563EB] focus:ring-[#2563EB]" />
                    <span class="text-sm font-medium text-[#374151]">Remember me</span>
                </label>
            </div>

            <button class="w-full rounded-xl bg-[#2563EB] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#1D4ED8] hover:shadow-md" type="submit">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
