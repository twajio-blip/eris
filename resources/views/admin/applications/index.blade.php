@extends('layouts.admin')

@php
    $isCompany = session()->has('company_id');
@endphp

@section('title', 'Applications — ERIS')
@section('page_title', 'Applications')

@section('content')
@if (session('success'))
    <div class="mb-5 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
        <span><i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i> {{ session('success') }}</span>
    </div>
@endif

{{-- Top Bar: Filters --}}
<div class="mb-5 rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
    <form method="GET" action="{{ route('admin.applications.index') }}" class="flex flex-wrap items-center gap-2.5">
        <div class="relative min-w-[220px] flex-1 sm:max-w-xs">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-muted"></i>
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search applicant, email, job, remarks..."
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

        <select name="job_id"
                onchange="this.form.submit()"
                class="rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs font-semibold text-ink outline-none focus:border-brand">
            <option value="">All Vacancies</option>
            @foreach($jobs as $vacancy)
                <option value="{{ $vacancy->JOBID }}" @selected((string) request('job_id') === (string) $vacancy->JOBID)>
                    {{ $vacancy->OCCUPATIONTITLE }}
                </option>
            @endforeach
        </select>

        <select name="status"
                onchange="this.form.submit()"
                class="rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs font-semibold text-ink outline-none focus:border-brand">
            <option value="">All Statuses</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending Review</option>
            <option value="reviewed" @selected(request('status') === 'reviewed')>Reviewed</option>
        </select>

        <button type="submit"
                class="cursor-pointer rounded-xl bg-slate-800 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-slate-900">
            Filter
        </button>

        @if (request()->hasAny(['search', 'status', 'company_id', 'job_id']))
            <a href="{{ route('admin.applications.index') }}"
               class="rounded-xl border border-line px-3 py-2 text-xs font-semibold text-muted hover:bg-slate-50">
                Reset
            </a>
        @endif
    </form>
</div>

{{-- Applications Table --}}
<div class="overflow-hidden rounded-2xl border border-[#e9eef6] bg-white shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead class="border-b border-line bg-slate-50/90 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-4 py-3">Applicant</th>
                    <th class="px-4 py-3">Applied Vacancy</th>
                    @if (!$isCompany)
                        <th class="px-4 py-3">Company</th>
                    @endif
                    <th class="px-4 py-3">Applied Date</th>
                    <th class="px-4 py-3">Status & Remarks</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line text-ink">
                @if ($applications->isEmpty())
                    <tr>
                        <td colspan="{{ $isCompany ? 5 : 6 }}" class="px-4 py-10 text-center text-sm text-muted">
                            No applications found matching your filters.
                        </td>
                    </tr>
                @else
                    @foreach($applications as $app)
                        @php
                            $applicant = $app->applicant;
                            $fullName = $applicant
                                ? trim($applicant->FNAME . ' ' . ($applicant->MNAME ? $applicant->MNAME . ' ' : '') . $applicant->LNAME)
                                : ($app->APPLICANT ?: 'Unknown Applicant');

                            $isPending = (bool) $app->PENDINGAPPLICATION;
                            $isApproved = !$isPending && $app->DATETIMEAPPROVED !== null;
                        @endphp
                        <tr class="transition-colors hover:bg-slate-50/70 {{ !$app->HVIEW ? 'bg-brand-soft/30' : '' }}">
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-[#152b4b]">{{ $fullName }}</span>
                                    @if (!$app->HVIEW)
                                        <span class="rounded-full bg-brand px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-wider text-white">
                                            New
                                        </span>
                                    @endif
                                </div>
                                <div class="mt-0.5 text-xs text-muted">
                                    {{ $applicant->EMAILADDRESS ?? 'No email' }}
                                    @if ($applicant?->CONTACTNO)
                                        • {{ $applicant->CONTACTNO }}
                                    @endif
                                </div>
                                @if ($applicant?->DEGREE)
                                    <div class="mt-0.5 text-[11px] font-semibold text-slate-600">
                                        {{ $applicant->DEGREE }}
                                    </div>
                                @endif
                            </td>

                            <td class="px-4 py-3.5">
                                <div class="font-bold text-[#152b4b]">{{ $app->job->OCCUPATIONTITLE ?? 'Deleted Vacancy' }}</div>
                                @if ($app->job?->CATEGORY)
                                    <span class="mt-1 inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-700">
                                        {{ $app->job->CATEGORY }}
                                    </span>
                                @endif
                            </td>

                            @if (!$isCompany)
                                <td class="px-4 py-3.5 text-xs font-semibold text-[#152b4b]">
                                    {{ $app->company->COMPANYNAME ?? 'N/A' }}
                                </td>
                            @endif

                            <td class="px-4 py-3.5 text-xs text-muted">
                                {{ $app->REGISTRATIONDATE?->format('M d, Y') ?? 'N/A' }}
                            </td>

                            <td class="px-4 py-3.5">
                                @if ($isPending)
                                    <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">
                                        Pending
                                    </span>
                                @elseif ($isApproved)
                                    <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">
                                        Approved
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-bold text-rose-700">
                                        Declined
                                    </span>
                                @endif

                                @if ($app->REMARKS)
                                    <div class="mt-1 max-w-xs truncate text-xs text-muted" title="{{ $app->REMARKS }}">
                                        {{ $app->REMARKS }}
                                    </div>
                                @endif
                            </td>

                            <td class="px-4 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.applications.show', $app) }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg bg-brand px-3 py-1.5 text-xs font-bold text-white transition hover:bg-brand-dark">
                                        <i class="fa-solid fa-eye text-[11px]"></i>
                                        <span>Review</span>
                                    </a>

                                    <form action="{{ route('admin.applications.destroy', $app) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this application record permanently?');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                title="Delete Application"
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

    @if ($applications->hasPages())
        <div class="border-t border-line px-4 py-3">
            {{ $applications->links() }}
        </div>
    @endif
</div>
@endsection