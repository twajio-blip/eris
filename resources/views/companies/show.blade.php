@extends('layouts.app')

@section('title', $company->COMPANYNAME . ' — ERIS')

@section('content')
@php
    $words = preg_split('/\s+/', trim((string) $company->COMPANYNAME), -1, PREG_SPLIT_NO_EMPTY);
    if (count($words) >= 2) {
        $initials = mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
    } else {
        $initials = mb_strtoupper(mb_substr($words[0] ?? 'CO', 0, 2));
    }

    $categoryThemes = [
        'bg-[#eaf2ff] text-[#1769e8]',
        'bg-[#fff6df] text-[#b7791f]',
        'bg-[#f3ecff] text-[#7c3aed]',
        'bg-[#e8f8f1] text-[#15976b]',
    ];
@endphp

<section class="bg-[#f8faff] bg-[linear-gradient(to_right,rgba(23,105,232,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.03)_1px,transparent_1px)] bg-[size:42px_42px] pt-28 pb-12 md:pt-32 md:pb-16">
    <div class="container">
        {{-- Breadcrumb --}}
        <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs font-semibold text-[#7b899d]">
            <a href="{{ route('home') }}" class="transition-colors hover:text-brand">Home</a>
            <i class="fa-solid fa-chevron-right text-[9px]"></i>
            <a href="{{ route('companies.index') }}" class="transition-colors hover:text-brand">Companies</a>
            <i class="fa-solid fa-chevron-right text-[9px]"></i>
            <span class="text-[#152b4b]">{{ $company->COMPANYNAME }}</span>
        </nav>

        {{-- Company Details Card --}}
        <div class="rounded-[22px] border border-[#e6edf8] bg-white p-6 shadow-[0_18px_45px_rgba(23,70,140,0.06)] md:p-8">
            <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                    {{-- Company Logo / Monogram --}}
                    <div class="grid h-20 w-20 shrink-0 place-items-center overflow-hidden rounded-2xl border border-[#e3ebf6] bg-white shadow-sm">
                        @if (!empty($company->COMPANYLOGO))
                            <img src="{{ asset($company->COMPANYLOGO) }}"
                                 alt="{{ $company->COMPANYNAME }}"
                                 class="h-full w-full object-contain p-2">
                        @else
                            <span class="grid h-full w-full place-items-center bg-gradient-to-br from-[#1769e8] to-[#0d54c7] font-head text-xl font-extrabold text-white">
                                {{ $initials }}
                            </span>
                        @endif
                    </div>

                    <div>
                        <div class="mb-2 flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#d1f2e4] bg-[#e8f8f1] px-3 py-1 text-[11px] font-bold text-[#15976b]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#15976b]"></span> Verified Employer
                            </span>
                            <span class="rounded-full border border-[#dbe7ff] bg-[#eef4ff] px-3 py-1 text-[11px] font-bold text-brand">
                                {{ $totalActiveJobs }} Active {{ \Illuminate\Support\Str::plural('Vacancy', $totalActiveJobs) }}
                            </span>
                        </div>

                        <h1 class="m-0 font-head text-[26px] font-extrabold tracking-[-0.8px] text-[#142b4d] md:text-[32px]">
                            {{ $company->COMPANYNAME }}
                        </h1>

                        <div class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-medium text-[#64748b]">
                            @if ($company->location?->LOCATION)
                                <span>
                                    <i class="fa-solid fa-map-pin mr-1.5 text-brand"></i>{{ $company->location->LOCATION }}
                                </span>
                            @endif
                            @if (!empty($company->COMPANYADDRESS))
                                <span>
                                    <i class="fa-solid fa-location-dot mr-1.5 text-brand"></i>{{ $company->COMPANYADDRESS }}
                                </span>
                            @endif
                            @if (!empty($company->COMPANYCONTACTNO))
                                <span>
                                    <i class="fa-solid fa-phone mr-1.5 text-brand"></i>{{ $company->COMPANYCONTACTNO }}
                                </span>
                            @endif
                            @if (!empty($company->COMPANYEMAIL))
                                <span>
                                    <i class="fa-solid fa-envelope mr-1.5 text-brand"></i>{{ $company->COMPANYEMAIL }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($totalActiveJobs > 0)
                    <a href="{{ route('jobs.index', ['company' => $company->COMPANYID]) }}"
                       class="inline-flex shrink-0 items-center justify-center rounded-xl bg-brand px-5 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
                        See All Jobs <i class="fa-solid fa-arrow-right ml-1.5"></i>
                    </a>
                @endif
            </div>

            {{-- About / Mission --}}
            <div class="mt-7 border-t border-[#eff3f9] pt-6">
                <h2 class="mb-2 font-head text-sm font-extrabold uppercase tracking-[1.2px] text-[#152b4b]">
                    About {{ $company->COMPANYNAME }}
                </h2>
                <p class="m-0 max-w-4xl whitespace-pre-line text-sm leading-relaxed text-[#52637a]">{{ $company->COMPANYMISSION ?: 'This verified organization is actively recruiting talented professionals through ERIS.' }}</p>
            </div>
        </div>

        {{-- Last 6 Active Jobs of This Company --}}
        <div class="mt-12">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <div class="mb-1.5 inline-flex items-center gap-1.5 rounded-full border border-[#dbe7ff] bg-[#eef4ff] px-3 py-1 text-[10px] font-extrabold uppercase tracking-[1.4px] text-brand">
                        <i class="fa-solid fa-briefcase"></i> Open Positions
                    </div>
                    <h2 class="m-0 font-head text-[22px] font-extrabold tracking-[-0.8px] text-[#142b4d] md:text-[26px]">
                        Latest Active Jobs at <span class="text-brand">{{ $company->COMPANYNAME }}</span>
                    </h2>
                </div>

                <a href="{{ route('jobs.index', ['company' => $company->COMPANYID]) }}"
                   class="group inline-flex items-center gap-1.5 text-xs font-extrabold text-brand transition-colors hover:text-brand-dark">
                    See All Jobs ({{ $totalActiveJobs }})
                    <i class="fa-regular fa-circle-right transition-transform duration-200 group-hover:translate-x-1"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                @forelse ($jobs as $job)
                    @php
                        $catClass = $categoryThemes[$loop->index % count($categoryThemes)];
                    @endphp

                    <div class="group flex h-full flex-col rounded-[16px] border border-[#e9eef6] bg-white px-6 py-[22px] shadow-[0_8px_24px_rgba(19,43,80,0.04)] transition-[transform,box-shadow,border-color] duration-200 hover:-translate-y-1 hover:border-[#cfe0ff] hover:shadow-[0_18px_40px_rgba(23,70,140,0.1)]">
                        <div class="mb-4 flex items-start justify-between gap-3">
                            <div>
                                <h3 class="m-0 font-head text-[18px] font-bold text-[#152b4b] transition-colors group-hover:text-brand">
                                    {{ $job->OCCUPATIONTITLE }}
                                </h3>
                                <div class="mt-1 text-xs text-[#7b899d]">
                                    <i class="fa-solid fa-location-dot mr-1 text-brand"></i>
                                    {{ $job->LOCATION ?: ($company->location?->LOCATION ?: ($company->COMPANYADDRESS ?: 'Flexible')) }}
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-end gap-2">
                                <span class="rounded-full px-[10px] py-1 text-[11px] font-bold {{ $catClass }}">
                                    {{ $job->CATEGORY }}
                                </span>
                                <span class="rounded-full border border-[#d1f2e4] bg-[#e8f8f1] px-[10px] py-1 text-[11px] font-bold text-[#15976b]">
                                    {{ $job->JOBSTATUS ?: 'Active' }}
                                </span>
                            </div>
                        </div>

                        <p class="mb-4 text-[12px] leading-relaxed text-[#7b899d]">
                            {{ \Illuminate\Support\Str::limit($job->QUALIFICATION_WORKEXPERIENCE ?: $job->JOBDESCRIPTION, 100) }}
                        </p>

                        <div class="mt-auto flex flex-wrap gap-2 border-b border-[#eff2f6] pb-4">
                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#eef5ff] px-[10px] py-[5px] text-[11px] font-semibold text-[#1d64d8]">
                                <i class="fa-solid fa-users"></i> {{ $job->REQ_NO_EMPLOYEES }} {{ \Illuminate\Support\Str::plural('Position', $job->REQ_NO_EMPLOYEES) }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#fff4e8] px-[10px] py-[5px] text-[11px] font-semibold text-[#b45309]">
                                <i class="fa-regular fa-clock"></i> {{ $job->DURATION_EMPLOYEMENT }}
                            </span>
                            @if ($job->DATEPOSTED)
                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#f4f6fa] px-[10px] py-[5px] text-[11px] font-semibold text-[#55657d]">
                                    <i class="fa-regular fa-calendar"></i> {{ $job->DATEPOSTED->format('M d, Y') }}
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between pt-4">
                            <div class="flex items-center gap-2">
                                @if ($job->IS_NEGOTIABLE)
                                    <strong class="font-head text-[15px] font-extrabold text-[#152b4b]">Negotiable</strong>
                                @else
                                    <strong class="font-head text-[16px] font-extrabold text-[#152b4b]">
                                        {{ number_format((float) $job->SALARIES, 0) }}
                                        <small class="font-sans text-[12px] font-medium text-[#8491a3]">/ salary</small>
                                    </strong>
                                @endif
                            </div>

                            <a href="{{ route('jobs.show', $job) }}"
                               class="inline-flex items-center rounded-[10px] border border-brand bg-brand px-4 py-2 text-[12px] font-bold text-white transition-colors duration-200 hover:border-brand-dark hover:bg-brand-dark">
                                View Details <i class="fa-solid fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl border border-[#e9eef6] bg-white p-8 text-center text-sm text-muted">
                        {{ $company->COMPANYNAME }} has no active job openings at the moment.
                    </div>
                @endforelse
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('jobs.index', ['company' => $company->COMPANYID]) }}"
                   class="inline-flex items-center justify-center rounded-full bg-brand px-7 py-3 text-sm font-bold text-white shadow-[0_10px_24px_rgba(23,105,232,0.22)] transition hover:bg-brand-dark">
                    See All Jobs ({{ $totalActiveJobs }}) <i class="fa-solid fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
