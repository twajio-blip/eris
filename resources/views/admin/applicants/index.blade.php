@extends('layouts.admin')

@section('title', 'Applicants — ERIS')
@section('page_title', 'Registered Applicants')

@section('content')
@if (session('success'))
    <div class="mb-5 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
        <span><i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i> {{ session('success') }}</span>
    </div>
@endif

{{-- Top Filter Bar --}}
<div class="mb-5 rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
    <form method="GET" action="{{ route('admin.applicants.index') }}" class="flex flex-wrap items-center gap-2.5">
        <div class="relative min-w-[240px] flex-1 sm:max-w-sm">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-muted"></i>
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search name, username, email, phone, degree..."
                   class="w-full rounded-xl border border-[#dce4f0] bg-slate-50/60 py-2 pl-9 pr-3 text-xs font-medium text-ink outline-none transition focus:border-brand focus:bg-white">
        </div>

        <select name="status"
                onchange="this.form.submit()"
                class="rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs font-semibold text-ink outline-none focus:border-brand">
            <option value="">All Statuses</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="disabled" @selected(request('status') === 'disabled')>Disabled</option>
        </select>

        <button type="submit"
                class="cursor-pointer rounded-xl bg-slate-800 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-slate-900">
            Filter
        </button>

        @if (request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.applicants.index') }}"
               class="rounded-xl border border-line px-3 py-2 text-xs font-semibold text-muted hover:bg-slate-50">
                Reset
            </a>
        @endif
    </form>
</div>

{{-- Applicants Table --}}
<div class="overflow-hidden rounded-2xl border border-[#e9eef6] bg-white shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead class="border-b border-line bg-slate-50/90 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-4 py-3">Applicant</th>
                    <th class="px-4 py-3">Contact & Username</th>
                    <th class="px-4 py-3">Qualification</th>
                    <th class="px-4 py-3">Applications</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line text-ink">
                @if ($applicants->isEmpty())
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-sm text-muted">
                            No registered applicants found matching your filters.
                        </td>
                    </tr>
                @else
                    @foreach($applicants as $applicant)
                        @php
                            $fullName = trim($applicant->FNAME . ' ' . ($applicant->MNAME ? $applicant->MNAME . ' ' : '') . $applicant->LNAME);
                            $status = $applicant->APPLICANTSTATUS ?? 'active';
                        @endphp
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-[#152b4b]">{{ $fullName ?: 'Unnamed Applicant' }}</div>
                                <div class="mt-0.5 text-xs text-muted">
                                    {{ $applicant->SEX ?: 'N/A' }}
                                    @if ($applicant->AGE)
                                        • {{ $applicant->AGE }} yrs
                                    @endif
                                    @if ($applicant->NATIONALID)
                                        • NID: {{ $applicant->NATIONALID }}
                                    @endif
                                </div>
                            </td>

                            <td class="px-4 py-3.5 text-xs">
                                <div class="font-semibold text-[#152b4b]">{{ $applicant->EMAILADDRESS ?: 'No email' }}</div>
                                <div class="mt-0.5 text-muted">
                                    {{ $applicant->CONTACTNO ?: 'No phone' }}
                                    @if ($applicant->USERNAME)
                                        • <span class="font-semibold text-slate-600">{{ '@' . $applicant->USERNAME }}</span>
                                    @endif
                                </div>
                            </td>

                            <td class="px-4 py-3.5 text-xs">
                                <div class="font-semibold text-[#152b4b]">{{ $applicant->DEGREE ?: 'Not specified' }}</div>
                                @if ($applicant->ADDRESS)
                                    <div class="mt-0.5 max-w-[200px] truncate text-muted" title="{{ $applicant->ADDRESS }}">
                                        {{ $applicant->ADDRESS }}
                                    </div>
                                @endif
                            </td>

                            <td class="px-4 py-3.5 text-xs">
                                <span class="inline-flex rounded-full bg-brand-soft px-2.5 py-0.5 font-bold text-brand">
                                    {{ $applicant->registrations_count }} {{ Str::plural('application', $applicant->registrations_count) }}
                                </span>
                            </td>

                            <td class="px-4 py-3.5">
                                @if ($status === 'active')
                                    <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-bold text-rose-700">
                                        Disabled
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.applicants.show', $applicant) }}"
                                       title="View Profile & History"
                                       class="grid h-8 w-8 place-items-center rounded-lg border border-line text-slate-600 transition hover:border-brand hover:text-brand">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </a>

                                    <a href="{{ route('admin.applicants.edit', $applicant) }}"
                                       title="Edit Applicant"
                                       class="grid h-8 w-8 place-items-center rounded-lg border border-line text-slate-600 transition hover:border-brand hover:text-brand">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </a>

                                    <form action="{{ route('admin.applicants.toggle-status', $applicant) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                title="{{ $status === 'active' ? 'Disable Account' : 'Enable Account' }}"
                                                class="grid h-8 w-8 cursor-pointer place-items-center rounded-lg border {{ $status === 'active' ? 'border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100' : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }} transition">
                                            <i class="fa-solid {{ $status === 'active' ? 'fa-ban' : 'fa-circle-check' }} text-xs"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.applicants.destroy', $applicant) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this applicant account and all their application records?');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                title="Delete Applicant"
                                                class="grid h-8 w-8 cursor-pointer place-items-center rounded-lg border border-rose-200 bg-rose-50 text-rose-600 transition hover:bg-rose-100">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    @if ($applicants->hasPages())
        <div class="border-t border-line px-4 py-3">
            {{ $applicants->links() }}
        </div>
    @endif
</div>
@endsection