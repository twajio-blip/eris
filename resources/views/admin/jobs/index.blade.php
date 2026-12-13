@extends('layouts.admin')

@php
    $isCompany = session()->has('company_id');
@endphp

@section('title', ($isCompany ? 'My Vacancies' : 'Vacancies') . ' — ERIS')
@section('page_title', $isCompany ? 'My Vacancies' : 'Vacancies')

@section('content')
@if (session('success'))
    <div class="mb-5 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
        <span><i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i> {{ session('success') }}</span>
    </div>
@endif

{{-- Top Bar: Filters & Post New Vacancy --}}
<div class="mb-5 flex flex-col gap-3 rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)] lg:flex-row lg:items-center lg:justify-between">
    <form method="GET" action="{{ route('admin.jobs.index') }}" class="flex flex-1 flex-wrap items-center gap-2.5">
        <div class="relative min-w-[220px] flex-1 sm:max-w-xs">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-muted"></i>
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search title, category, sector..."
                   class="w-full rounded-xl border border-[#dce4f0] bg-slate-50/60 py-2 pl-9 pr-3 text-xs font-medium text-ink outline-none transition focus:border-brand focus:bg-white">
        </div>

        @if (!$isCompany)
            <select name="company_id"
                    onchange="this.form.submit()"
                    class="rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs font-semibold text-ink outline-none focus:border-brand">
                <option value="">All Companies</option>
                @foreach($companies as $comp)
                    <option value="{{ $comp->COMPANYID }}" @selected((string) request('company_id') === (string) $comp->COMPANYID)>
                        {{ $comp->COMPANYNAME }}
                    </option>
                @endforeach
            </select>
        @endif

        <select name="status"
                onchange="this.form.submit()"
                class="rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs font-semibold text-ink outline-none focus:border-brand">
            <option value="">All Statuses</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending Approval{{ ($pendingCount ?? 0) > 0 ? " ({$pendingCount})" : '' }}</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="deactive" @selected(request('status') === 'deactive')>Deactive</option>
        </select>

        <button type="submit"
                class="cursor-pointer rounded-xl bg-slate-800 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-slate-900">
            Filter
        </button>

        @if (request()->hasAny(['search', 'status', 'company_id']))
            <a href="{{ route('admin.jobs.index') }}"
               class="rounded-xl border border-line px-3 py-2 text-xs font-semibold text-muted hover:bg-slate-50">
                Reset
            </a>
        @endif
    </form>

    <a href="{{ route('admin.jobs.create') }}"
       class="inline-flex items-center justify-center gap-2 rounded-full bg-brand px-4 py-2 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
        <i class="fa-solid fa-plus"></i>
        <span>Post Vacancy</span>
    </a>
</div>

{{-- Vacancies Table --}}
<div class="overflow-hidden rounded-2xl border border-[#e9eef6] bg-white shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead class="border-b border-line bg-slate-50/90 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-4 py-3">Vacancy Title</th>
                    @if (!$isCompany)
                        <th class="px-4 py-3">Company</th>
                    @endif
                    <th class="px-4 py-3">Employment Type</th>
                    <th class="px-4 py-3">Salary & Needed</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Schedule</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line text-ink">
                @if ($jobs->isEmpty())
                    <tr>
                        <td colspan="{{ $isCompany ? 6 : 7 }}" class="px-4 py-10 text-center text-sm text-muted">
                            No vacancies found. Click <strong>Post Vacancy</strong> to create one.
                        </td>
                    </tr>
                @else
                    @foreach($jobs as $job)
                        @php
                            $isPending = ($job->JOBSTATUS ?? 'active') === 'pending';
                            $isActive = ($job->JOBSTATUS ?? 'active') === 'active';
                            $isScheduled = $job->isScheduled();
                            $isExpired = $job->isExpired();
                        @endphp
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-[#152b4b]">{{ $job->OCCUPATIONTITLE }}</div>
                                <div class="mt-1 flex flex-wrap items-center gap-1.5 text-xs">
                                    <span class="inline-flex rounded-full bg-brand-soft px-2 py-0.5 text-[11px] font-bold text-brand">
                                        {{ $job->CATEGORY }}
                                    </span>
                                    @if ($job->SECTOR_VACANCY)
                                        <span class="text-muted">• {{ $job->SECTOR_VACANCY }}</span>
                                    @endif
                                </div>
                            </td>

                            @if (!$isCompany)
                                <td class="px-4 py-3.5 text-xs font-semibold text-[#152b4b]">
                                    {{ $job->company->COMPANYNAME ?? 'N/A' }}
                                </td>
                            @endif

                            <td class="px-4 py-3.5 text-xs font-semibold text-slate-700">
                                <div>{{ $job->DURATION_EMPLOYEMENT }}</div>
                                <div class="text-[11px] font-normal text-muted">{{ $job->PREFEREDSEX }}</div>
                            </td>

                            <td class="px-4 py-3.5 text-xs">
                                <div class="font-bold text-[#152b4b]">{{ number_format((float) $job->SALARIES, 2) }}</div>
                                <div class="text-muted">{{ $job->REQ_NO_EMPLOYEES }} {{ Str::plural('opening', $job->REQ_NO_EMPLOYEES) }} • {{ $job->registrations_count }} applied</div>
                            </td>

                            <td class="px-4 py-3.5">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @if ($isPending)
                                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">
                                            Pending Approval
                                        </span>

                                        @if (!$isCompany)
                                            <form action="{{ route('admin.jobs.approve', $job) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="cursor-pointer rounded-full bg-emerald-600 px-2.5 py-0.5 text-[11px] font-bold text-white transition hover:bg-emerald-700">
                                                    <i class="fa-solid fa-check mr-1"></i> Approve
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <form action="{{ route('admin.jobs.toggle-status', $job) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    title="Click to toggle status"
                                                    class="cursor-pointer rounded-full px-2.5 py-0.5 text-[11px] font-bold transition {{ $isActive ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-rose-100 text-rose-700 hover:bg-rose-200' }}">
                                                {{ $isActive ? 'Active' : 'Deactive' }}
                                            </button>
                                        </form>
                                    @endif

                                    @if ($isScheduled)
                                        <span class="rounded-full bg-sky-100 px-2 py-0.5 text-[10px] font-bold text-sky-800">
                                            Scheduled
                                        </span>
                                    @elseif ($isExpired)
                                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800">
                                            Expired
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <td class="px-4 py-3.5 text-xs">
                                <div class="text-muted">Posted: {{ $job->DATEPOSTED?->format('M d, Y') ?? 'N/A' }}</div>

                                @if ($job->STARTTIME)
                                    <div class="mt-0.5 font-semibold {{ $isScheduled ? 'text-sky-700' : 'text-slate-600' }}">
                                        Starts: {{ $job->STARTTIME->format('M d, Y h:i A') }}
                                    </div>
                                @endif

                                @if ($job->DEADLINE)
                                    <div class="mt-0.5 font-semibold {{ $isExpired ? 'text-rose-600' : 'text-slate-700' }}">
                                        Closes: {{ $job->DEADLINE->format('M d, Y h:i A') }}
                                    </div>
                                @elseif (!$job->STARTTIME)
                                    <div class="mt-0.5 text-[11px] text-muted">Always open</div>
                                @endif
                            </td>

                            <td class="px-4 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.jobs.edit', $job) }}"
                                       title="Edit Vacancy"
                                       class="grid h-8 w-8 place-items-center rounded-lg border border-line text-slate-600 transition hover:border-brand hover:text-brand">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </a>

                                    <form action="{{ route('admin.jobs.destroy', $job) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this vacancy permanently?');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                title="Delete Vacancy"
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

    @if ($jobs->hasPages())
        <div class="border-t border-line px-4 py-3">
            {{ $jobs->links() }}
        </div>
    @endif
</div>
@endsection