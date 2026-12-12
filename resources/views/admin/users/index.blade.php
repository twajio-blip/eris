@extends('layouts.admin')

@section('title', 'Admin Users — ERIS')
@section('page_title', 'Admin & Staff Users')

@section('content')
@if (session('success'))
    <div class="mb-5 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
        <span><i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i> {{ session('success') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
        <i class="fa-solid fa-circle-exclamation mr-2 text-rose-600"></i> {{ $errors->first() }}
    </div>
@endif

{{-- Top Filter & Create Bar --}}
<div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-1 flex-wrap items-center gap-2.5">
        <div class="relative min-w-[220px] flex-1 sm:max-w-xs">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-muted"></i>
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search full name or username..."
                   class="w-full rounded-xl border border-[#dce4f0] bg-slate-50/60 py-2 pl-9 pr-3 text-xs font-medium text-ink outline-none transition focus:border-brand focus:bg-white">
        </div>

        <select name="role"
                onchange="this.form.submit()"
                class="rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs font-semibold text-ink outline-none focus:border-brand">
            <option value="">All Roles</option>
            <option value="Administrator" @selected(request('role') === 'Administrator')>Administrator</option>
            <option value="Staff" @selected(request('role') === 'Staff')>Staff</option>
        </select>

        <button type="submit"
                class="cursor-pointer rounded-xl bg-slate-800 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-slate-900">
            Filter
        </button>

        @if (request()->hasAny(['search', 'role']))
            <a href="{{ route('admin.users.index') }}"
               class="rounded-xl border border-line px-3 py-2 text-xs font-semibold text-muted hover:bg-slate-50">
                Reset
            </a>
        @endif
    </form>

    <a href="{{ route('admin.users.create') }}"
       class="inline-flex items-center gap-2 rounded-full bg-brand px-4 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
        <i class="fa-solid fa-user-plus"></i>
        <span>Add Admin User</span>
    </a>
</div>

{{-- Users Table --}}
<div class="overflow-hidden rounded-2xl border border-[#e9eef6] bg-white shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead class="border-b border-line bg-slate-50/90 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-4 py-3">User ID</th>
                    <th class="px-4 py-3">Full Name</th>
                    <th class="px-4 py-3">Username</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line text-ink">
                @if ($users->isEmpty())
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-sm text-muted">
                            No admin or staff users found matching your filters.
                        </td>
                    </tr>
                @else
                    @foreach($users as $user)
                        @php
                            $isSelf = (int) session('admin_user_id') === (int) $user->USERID;
                            $role = $user->ROLE ?: 'Administrator';
                        @endphp
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="px-4 py-3.5 text-xs font-bold text-muted">
                                #{{ $user->USERID }}
                            </td>

                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-[#152b4b]">{{ $user->FULLNAME ?: $user->USERNAME }}</span>
                                    @if ($isSelf)
                                        <span class="rounded-full bg-brand-soft px-2 py-0.5 text-[10px] font-extrabold text-brand">
                                            You
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <td class="px-4 py-3.5 text-xs font-semibold text-slate-700">
                                {{ '@' . $user->USERNAME }}
                            </td>

                            <td class="px-4 py-3.5">
                                @if ($role === 'Administrator')
                                    <span class="inline-flex rounded-full bg-indigo-100 px-2.5 py-0.5 text-[11px] font-bold text-indigo-700">
                                        Administrator
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                                        {{ $role }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       title="Edit User"
                                       class="grid h-8 w-8 place-items-center rounded-lg border border-line text-slate-600 transition hover:border-brand hover:text-brand">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </a>

                                    @if (!$isSelf)
                                        <form action="{{ route('admin.users.destroy', $user) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this panel user account?');"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Delete User"
                                                    class="grid h-8 w-8 cursor-pointer place-items-center rounded-lg border border-rose-200 bg-rose-50 text-rose-600 transition hover:bg-rose-100">
                                                <i class="fa-solid fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())
        <div class="border-t border-line px-4 py-3">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection