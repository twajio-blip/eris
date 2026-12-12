@extends('layouts.admin')

@php
    $isCompany = session()->has('company_id');
@endphp

@section('title', ($isCompany ? 'Company Dashboard' : 'Dashboard') . ' — ERIS')
@section('page_title', $isCompany ? 'Company Dashboard' : 'Dashboard')

@section('content')
{{-- Flash Alert --}}
@if (session('success'))
    <div class="mb-5 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
        <span><i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i> {{ session('success') }}</span>
    </div>
@endif

{{-- Top KPI Stat Cards --}}
<div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 {{ $isCompany ? 'lg:grid-cols-3' : 'md:grid-cols-3 xl:grid-cols-6' }}">
    @if (!$isCompany)
        {{-- Companies (Admin Only) --}}
        <div class="flex items-center gap-3.5 rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)] transition duration-200 hover:-translate-y-0.5 hover:border-[#cfe0ff]">
            <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand/10 text-base text-brand">
                <i class="fa-solid fa-building"></i>
            </div>
            <div>
                <div class="font-head text-2xl font-extrabold leading-tight text-[#152b4b]">{{ $counts['companies'] }}</div>
                <div class="text-xs font-medium text-muted">Companies</div>
            </div>
        </div>
    @endif

    {{-- Vacancies --}}
    <div class="flex items-center gap-3.5 rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)] transition duration-200 hover:-translate-y-0.5 hover:border-[#cfe0ff]">
        <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-emerald-500/10 text-base text-emerald-600">
            <i class="fa-solid fa-briefcase"></i>
        </div>
        <div>
            <div class="font-head text-2xl font-extrabold leading-tight text-[#152b4b]">{{ $counts['jobs'] }}</div>
            <div class="text-xs font-medium text-muted">{{ $isCompany ? 'My Vacancies' : 'Vacancies' }}</div>
        </div>
    </div>

    @if (!$isCompany)
        {{-- Categories (Admin Only) --}}
        <div class="flex items-center gap-3.5 rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)] transition duration-200 hover:-translate-y-0.5 hover:border-[#cfe0ff]">
            <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-sky-500/10 text-base text-sky-600">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <div>
                <div class="font-head text-2xl font-extrabold leading-tight text-[#152b4b]">{{ $counts['categories'] }}</div>
                <div class="text-xs font-medium text-muted">Categories</div>
            </div>
        </div>
    @endif

    {{-- Applicants --}}
    <div class="flex items-center gap-3.5 rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)] transition duration-200 hover:-translate-y-0.5 hover:border-[#cfe0ff]">
        <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-amber-500/10 text-base text-amber-600">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <div class="font-head text-2xl font-extrabold leading-tight text-[#152b4b]">{{ $counts['applicants'] }}</div>
            <div class="text-xs font-medium text-muted">{{ $isCompany ? 'My Applicants' : 'Applicants' }}</div>
        </div>
    </div>

    {{-- Applications --}}
    <div class="flex items-center gap-3.5 rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)] transition duration-200 hover:-translate-y-0.5 hover:border-[#cfe0ff]">
        <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-slate-500/10 text-base text-slate-600">
            <i class="fa-solid fa-file-signature"></i>
        </div>
        <div>
            <div class="font-head text-2xl font-extrabold leading-tight text-[#152b4b]">{{ $counts['applications'] }}</div>
            <div class="text-xs font-medium text-muted">Applications</div>
        </div>
    </div>

    @if (!$isCompany)
        {{-- Admin Users (Admin Only) --}}
        <div class="flex items-center gap-3.5 rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)] transition duration-200 hover:-translate-y-0.5 hover:border-[#cfe0ff]">
            <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-rose-500/10 text-base text-rose-600">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <div>
                <div class="font-head text-2xl font-extrabold leading-tight text-[#152b4b]">{{ $counts['users'] }}</div>
                <div class="text-xs font-medium text-muted">Admin Users</div>
            </div>
        </div>
    @endif
</div>

{{-- Bottom 2 Data Tables --}}
<div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
    {{-- Recent Job Vacancies --}}
    <div class="rounded-2xl border border-[#e9eef6] bg-white p-5 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        <h2 class="mb-4 font-head text-base font-bold text-[#152b4b]">
            {{ $isCompany ? 'My Recent Job Vacancies' : 'Recent Job Vacancies' }}
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm">
                <thead class="border-b border-line bg-slate-50/80 text-xs font-bold uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-3.5 py-2.5">Title</th>
                        @if (!$isCompany)
                            <th class="px-3.5 py-2.5">Company</th>
                        @endif
                        <th class="px-3.5 py-2.5">Category</th>
                        <th class="px-3.5 py-2.5">Needed</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line text-ink">
                    @forelse ($recentJobs as $job)
                        <tr class="transition-colors hover:bg-slate-50/60">
                            <td class="px-3.5 py-3 font-semibold text-[#152b4b]">{{ $job->OCCUPATIONTITLE }}</td>
                            @if (!$isCompany)
                                <td class="px-3.5 py-3 text-muted">{{ $job->company->COMPANYNAME ?? 'N/A' }}</td>
                            @endif
                            <td class="px-3.5 py-3">
                                <span class="inline-flex rounded-full bg-brand-soft px-2.5 py-0.5 text-xs font-bold text-brand">
                                    {{ $job->CATEGORY }}
                                </span>
                            </td>
                            <td class="px-3.5 py-3 font-medium">{{ $job->REQ_NO_EMPLOYEES }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isCompany ? 3 : 4 }}" class="px-3.5 py-6 text-center text-sm text-muted">
                                No job vacancies found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Applications --}}
    <div class="rounded-2xl border border-[#e9eef6] bg-white p-5 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        <h2 class="mb-4 font-head text-base font-bold text-[#152b4b]">
            {{ $isCompany ? 'Recent Applications to My Jobs' : 'Recent Applications' }}
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm">
                <thead class="border-b border-line bg-slate-50/80 text-xs font-bold uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-3.5 py-2.5">Applicant</th>
                        <th class="px-3.5 py-2.5">Job</th>
                        <th class="px-3.5 py-2.5">Date</th>
                        <th class="px-3.5 py-2.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line text-ink">
                    @forelse ($recentApplications as $application)
                        <tr class="transition-colors hover:bg-slate-50/60">
                            <td class="px-3.5 py-3 font-semibold text-[#152b4b]">{{ $application->APPLICANT }}</td>
                            <td class="px-3.5 py-3 text-muted">{{ $application->job->OCCUPATIONTITLE ?? 'N/A' }}</td>
                            <td class="px-3.5 py-3 text-muted">{{ $application->REGISTRATIONDATE?->format('M d, Y') ?? 'N/A' }}</td>
                            <td class="px-3.5 py-3">
                                @if ($application->PENDINGAPPLICATION)
                                    <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800">
                                        Pending
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-700">
                                        Reviewed
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-3.5 py-6 text-center text-sm text-muted">No applications found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection