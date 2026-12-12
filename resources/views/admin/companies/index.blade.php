@extends('layouts.admin')

@php
    $isCompany = session()->has('company_id');
@endphp

@section('title', ($isCompany ? 'My Company' : 'Manage Companies') . ' — ERIS')
@section('page_title', $isCompany ? 'My Company' : 'Companies')

@section('content')
{{-- Flash Alert --}}
@if (session('success'))
    <div class="mb-5 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
        <span><i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i> {{ session('success') }}</span>
    </div>
@endif

@if (!$isCompany)
    {{-- Top Action Bar: Auto-Accept Toggle + Create Company (Admin Only) --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        <div class="flex flex-wrap items-center gap-3">
            <form action="{{ route('admin.companies.toggle-auto-accept') }}" method="POST" class="inline-flex items-center">
                @csrf
                <button type="submit"
                        class="inline-flex cursor-pointer items-center gap-2.5 rounded-xl border px-4 py-2 text-xs font-bold transition {{ $autoAccept ? 'border-emerald-200 bg-emerald-50 text-emerald-800 hover:bg-emerald-100' : 'border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100' }}">
                    <span class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors {{ $autoAccept ? 'bg-emerald-500' : 'bg-slate-300' }}">
                        <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition-transform {{ $autoAccept ? 'translate-x-4.5' : 'translate-x-1' }}"></span>
                    </span>
                    <span>Auto-Accept New Companies: {{ $autoAccept ? 'ON' : 'OFF' }}</span>
                </button>
            </form>
            <span class="text-xs text-muted">
                {{ $autoAccept ? 'New registrations become active immediately.' : 'New registrations stay pending until approved.' }}
            </span>
        </div>

        <a href="{{ route('admin.companies.create') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-brand px-4 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
            <i class="fa-solid fa-plus"></i> Create Company
        </a>
    </div>

    {{-- Status Filter Tabs & Search (Admin Only) --}}
    <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.companies.index') }}"
               class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ !$status ? 'bg-brand text-white' : 'border border-line bg-white text-ink hover:bg-slate-50' }}">
                All ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.companies.index', ['status' => 'pending']) }}"
               class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ $status === 'pending' ? 'bg-amber-500 text-white' : 'border border-line bg-white text-amber-700 hover:bg-amber-50' }}">
                Pending ({{ $counts['pending'] }})
            </a>
            <a href="{{ route('admin.companies.index', ['status' => 'active']) }}"
               class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ $status === 'active' ? 'bg-emerald-600 text-white' : 'border border-line bg-white text-emerald-700 hover:bg-emerald-50' }}">
                Active ({{ $counts['active'] }})
            </a>
            <a href="{{ route('admin.companies.index', ['status' => 'inactive']) }}"
               class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ $status === 'inactive' ? 'bg-slate-700 text-white' : 'border border-line bg-white text-slate-600 hover:bg-slate-50' }}">
                Inactive ({{ $counts['inactive'] }})
            </a>
        </div>

        <form action="{{ route('admin.companies.index') }}" method="GET" class="flex items-center gap-2">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Search company name, email..."
                   class="w-60 rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2 text-xs font-medium text-ink outline-none focus:border-brand">
            <button type="submit" class="rounded-xl bg-navy px-3.5 py-2 text-xs font-bold text-white hover:opacity-90">
                Search
            </button>
        </form>
    </div>
@endif

{{-- Companies Table --}}
<div class="overflow-hidden rounded-2xl border border-[#e9eef6] bg-white shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead class="border-b border-line bg-slate-50/80 text-xs font-bold uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-4 py-3">Company</th>
                    <th class="px-4 py-3">Contact &amp; Address</th>
                    <th class="px-4 py-3">Open Jobs</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line text-ink">
                @forelse ($companies as $company)
                    <tr class="transition-colors hover:bg-slate-50/60">
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-soft font-head text-xs font-extrabold text-brand">
                                    {{ strtoupper(substr($company->COMPANYNAME, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="font-bold text-[#152b4b]">{{ $company->COMPANYNAME }}</div>
                                    <div class="text-xs text-muted">{{ $company->COMPANYEMAIL ?? 'No email' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-muted">
                            <div class="font-medium text-ink">{{ $company->COMPANYCONTACTNO }}</div>
                            <div>{{ \Illuminate\Support\Str::limit($company->COMPANYADDRESS, 36) }}</div>
                        </td>
                        <td class="px-4 py-3.5 font-semibold text-[#152b4b]">
                            {{ $company->jobs_count }}
                        </td>
                        <td class="px-4 py-3.5">
                            @if ($company->COMPANYSTATUS === 'active')
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Active
                                </span>
                            @elseif ($company->COMPANYSTATUS === 'pending')
                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> Pending
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-600">
                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span> Inactive
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center justify-end gap-2">
                                @if (!$isCompany)
                                    @if ($company->COMPANYSTATUS === 'pending')
                                        <form action="{{ route('admin.companies.approve', $company) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="cursor-pointer rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-emerald-700">
                                                <i class="fa-solid fa-check mr-1"></i> Accept
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.companies.toggle-status', $company) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="cursor-pointer rounded-lg border px-2.5 py-1.5 text-xs font-bold transition {{ $company->COMPANYSTATUS === 'active' ? 'border-slate-200 text-slate-600 hover:bg-slate-100' : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                                {{ $company->COMPANYSTATUS === 'active' ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    @endif
                                @endif

                                <a href="{{ route('admin.companies.edit', $company) }}"
                                   class="rounded-lg border border-line bg-white px-2.5 py-1.5 text-xs font-bold text-ink transition hover:bg-slate-50">
                                    Edit
                                </a>

                                @if (!$isCompany)
                                    <form action="{{ route('admin.companies.destroy', $company) }}" method="POST"
                                          onsubmit="return confirm('Delete this company?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="cursor-pointer rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-bold text-rose-600 transition hover:bg-rose-100">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-sm text-muted">No companies found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if (!$isCompany)
    <div class="mt-6 flex justify-center">
        {{ $companies->links() }}
    </div>
@endif
@endsection