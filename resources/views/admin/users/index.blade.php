@extends('admin.layout')

@section('content')
    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-8 shadow-sm">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-[#2563EB]">Users</p>
            <h2 class="mt-2 text-3xl font-bold text-[#111827]">Registered Users</h2>
        </div>

        <div class="mt-8 overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b-2 border-[#E5E7EB]">
                        <th class="px-4 py-4 text-sm font-bold text-[#111827]">Name</th>
                        <th class="px-4 py-4 text-sm font-bold text-[#111827]">Email</th>
                        <th class="px-4 py-4 text-sm font-bold text-[#111827]">Role</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-b border-[#E5E7EB] hover:bg-gray-50 transition">
                            <td class="px-4 py-5">
                                <span class="font-bold text-[#111827]">{{ $user->name }}</span>
                            </td>
                            <td class="px-4 py-5 text-[#374151]">{{ $user->email }}</td>
                            <td class="px-4 py-5">
                                @if ($user->is_admin)
                                    <span class="inline-flex rounded-full bg-[#FEF3C7] px-4 py-1.5 text-xs font-bold text-[#D97706]">Admin</span>
                                @else
                                    <span class="inline-flex rounded-full bg-[#DBEAFE] px-4 py-1.5 text-xs font-bold text-[#1D4ED8]">Customer</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-8 text-center text-[#6B7280]" colspan="3">No users yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $users->links() }}
        </div>
    </div>
@endsection
