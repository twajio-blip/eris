@extends('layouts.admin')

@section('title', 'My Company — ERIS')
@section('page_title', 'My Company')

@section('content')
@if (session('success'))
    <div class="mb-5 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
        <span><i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i> {{ session('success') }}</span>
    </div>
@endif

@php
    $statusBadge = match ($company->COMPANYSTATUS) {
        'active'  => 'bg-emerald-100 text-emerald-800',
        'pending' => 'bg-amber-100 text-amber-800',
        default   => 'bg-slate-100 text-slate-700',
    };
@endphp

<div class="mx-auto max-w-3xl space-y-6">
    {{-- Header Profile Card --}}
    <div class="rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)] sm:p-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="grid h-18 w-18 shrink-0 place-items-center overflow-hidden rounded-2xl border border-[#e5ecf6] bg-slate-50">
                    @if (!empty($company->COMPANYLOGO))
                        <img src="{{ asset($company->COMPANYLOGO) }}"
                             alt="{{ $company->COMPANYNAME }}"
                             class="h-full w-full object-cover">
                    @else
                        <i class="fa-solid fa-building text-2xl text-slate-400"></i>
                    @endif
                </div>

                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="font-head text-xl font-extrabold text-[#152b4b]">
                            {{ $company->COMPANYNAME }}
                        </h1>
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase {{ $statusBadge }}">
                            {{ $company->COMPANYSTATUS }}
                        </span>
                    </div>
                    <p class="mt-0.5 text-xs text-muted">
                        <i class="fa-solid fa-briefcase mr-1 text-slate-400"></i>
                        {{ $company->jobs_count }} {{ Str::plural('Vacancy', $company->jobs_count) }} Posted
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.companies.edit', $company) }}"
               class="inline-flex items-center justify-center gap-2 rounded-full bg-brand px-5 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
                <i class="fa-solid fa-pen-to-square"></i>
                <span>Edit Company Profile</span>
            </a>
        </div>
    </div>

    {{-- Company Details Card --}}
    <div class="rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)] sm:p-8">
        <h2 class="mb-5 font-head text-base font-extrabold text-[#152b4b]">Company Information</h2>

        <dl class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div class="rounded-xl border border-[#eef2f8] bg-[#fafcff] p-4">
                <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Company Email</dt>
                <dd class="mt-1 text-sm font-semibold text-[#152b4b]">
                    <i class="fa-regular fa-envelope mr-1.5 text-brand"></i>
                    {{ $company->COMPANYEMAIL ?: 'Not provided' }}
                </dd>
            </div>

            <div class="rounded-xl border border-[#eef2f8] bg-[#fafcff] p-4">
                <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Contact Number</dt>
                <dd class="mt-1 text-sm font-semibold text-[#152b4b]">
                    <i class="fa-solid fa-phone mr-1.5 text-brand"></i>
                    {{ $company->COMPANYCONTACTNO ?: 'Not provided' }}
                </dd>
            </div>

            <div class="rounded-xl border border-[#eef2f8] bg-[#fafcff] p-4">
                <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Location</dt>
                <dd class="mt-1 text-sm font-semibold text-[#152b4b]">
                    <i class="fa-solid fa-location-dot mr-1.5 text-brand"></i>
                    {{ $company->location->LOCATION ?? 'Not specified' }}
                </dd>
            </div>

            <div class="rounded-xl border border-[#eef2f8] bg-[#fafcff] p-4">
                <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Business Address</dt>
                <dd class="mt-1 text-sm font-semibold text-[#152b4b]">
                    <i class="fa-solid fa-house mr-1.5 text-brand"></i>
                    {{ $company->COMPANYADDRESS ?: 'Not provided' }}
                </dd>
            </div>

            <div class="rounded-xl border border-[#eef2f8] bg-[#fafcff] p-4 sm:col-span-2">
                <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Company Mission / About</dt>
                <dd class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-ink">
                    {{ $company->COMPANYMISSION ?: 'No company mission added yet.' }}
                </dd>
            </div>
        </dl>
    </div>
</div>
@endsection
