@extends('layouts.app')

@section('title', $job->OCCUPATIONTITLE . ' — ERIS')

@section('content')
<section class="bg-[#f8faff] bg-[linear-gradient(to_right,rgba(23,105,232,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.03)_1px,transparent_1px)] bg-[size:42px_42px] py-[58px] md:py-[68px] lg:py-[85px]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Back Link --}}
        <div class="mb-6">
            <a href="{{ route('jobs.index') }}"
               class="group inline-flex items-center text-[13px] font-extrabold text-brand transition-colors hover:text-brand-dark">
                <i class="fa-solid fa-arrow-left mr-1.5 transition-transform duration-200 group-hover:-translate-x-1"></i>
                Back to All Jobs
            </a>
        </div>

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            {{-- Left Column: Job Details Card --}}
            <div class="lg:col-span-8">
                <div class="rounded-[16px] border border-[#e9eef6] bg-white px-6 py-[26px] shadow-[0_8px_24px_rgba(19,43,80,0.04)] sm:px-8">
                    {{-- Header Row --}}
                    <div class="mb-5 flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <span class="mb-2.5 inline-block rounded-full border border-[#d1f2e4] bg-[#e8f8f1] px-[10px] py-1 text-[11px] font-bold text-[#15976b]">
                                {{ $job->CATEGORY }}
                            </span>
                            <h1 class="mb-1.5 font-head text-[26px] font-extrabold leading-tight tracking-[-0.8px] text-[#142b4d] sm:text-[32px]">
                                {{ $job->OCCUPATIONTITLE }}
                            </h1>
                            <div class="text-[13px] text-muted">
                                <i class="fa-solid fa-building mr-1 text-brand"></i>
                                {{ $job->company->COMPANYNAME ?? 'Unknown Company' }}
                                @if (!empty($job->company?->COMPANYADDRESS))
                                    <span class="mx-1.5">&middot;</span>
                                    <i class="fa-solid fa-location-dot mr-1 text-brand"></i>
                                    {{ $job->company->COMPANYADDRESS }}
                                @endif
                            </div>
                        </div>

                        <div class="lg:text-right">
                            <div class="font-head text-2xl font-extrabold text-brand">
                                {{ number_format($job->SALARIES, 0) }}
                            </div>
                            <small class="text-xs font-medium text-muted">Salary</small>
                        </div>
                    </div>

                    <hr class="my-5 border-line">

                    {{-- Key Metadata Grid --}}
                    <div class="mb-7 grid grid-cols-2 gap-4 rounded-xl border border-[#eef2f8] bg-[#fafcff] p-4 sm:grid-cols-4">
                        <div>
                            <small class="mb-0.5 block text-[11px] font-medium text-muted">Vacancies</small>
                            <strong class="font-head text-sm font-bold text-[#152b4b]">{{ $job->REQ_NO_EMPLOYEES }}</strong>
                        </div>
                        <div>
                            <small class="mb-0.5 block text-[11px] font-medium text-muted">Duration</small>
                            <strong class="font-head text-sm font-bold text-[#152b4b]">{{ $job->DURATION_EMPLOYEMENT }}</strong>
                        </div>
                        <div>
                            <small class="mb-0.5 block text-[11px] font-medium text-muted">Preferred Sex</small>
                            <strong class="font-head text-sm font-bold text-[#152b4b]">{{ $job->PREFEREDSEX }}</strong>
                        </div>
                        <div>
                            <small class="mb-0.5 block text-[11px] font-medium text-muted">Date Posted</small>
                            <strong class="font-head text-sm font-bold text-[#152b4b]">{{ $job->DATEPOSTED?->format('M d, Y') ?? 'N/A' }}</strong>
                        </div>
                    </div>

                    {{-- Job Description --}}
                    <h5 class="mb-2 font-head text-base font-bold text-[#142b4d]">Job Description</h5>
                    <p class="whitespace-pre-line text-[14px] leading-[1.75] text-[#52627a]">{{ $job->JOBDESCRIPTION }}</p>

                    {{-- Qualifications --}}
                    <h5 class="mb-2 mt-6 font-head text-base font-bold text-[#142b4d]">Qualifications &amp; Work Experience</h5>
                    <p class="whitespace-pre-line text-[14px] leading-[1.75] text-[#52627a]">{{ $job->QUALIFICATION_WORKEXPERIENCE }}</p>

                    {{-- Sector / Vacancy --}}
                    @if (!empty($job->SECTOR_VACANCY))
                        <h5 class="mb-2 mt-6 font-head text-base font-bold text-[#142b4d]">Sector / Vacancy</h5>
                        <p class="text-[14px] leading-[1.75] text-[#52627a]">{{ $job->SECTOR_VACANCY }}</p>
                    @endif
                </div>
            </div>

            {{-- Right Column: Company Card & Related Jobs --}}
            <div class="space-y-6 lg:col-span-4">
                {{-- About the Company --}}
                <div class="rounded-[16px] border border-[#e9eef6] bg-white px-6 py-[22px] shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
                    <h5 class="mb-3 font-head text-base font-bold text-[#142b4d]">About the Company</h5>
                    <p class="mb-1.5 text-sm font-bold text-[#152b4b]">
                        {{ $job->company->COMPANYNAME ?? 'Unknown Company' }}
                    </p>

                    @if (!empty($job->company?->COMPANYADDRESS))
                        <p class="mb-1.5 text-xs text-muted">
                            <i class="fa-solid fa-location-dot mr-1.5 text-brand"></i>
                            {{ $job->company->COMPANYADDRESS }}
                        </p>
                    @endif

                    @if (!empty($job->company?->COMPANYCONTACTNO))
                        <p class="mb-3 text-xs text-muted">
                            <i class="fa-solid fa-phone mr-1.5 text-brand"></i>
                            {{ $job->company->COMPANYCONTACTNO }}
                        </p>
                    @endif

                    @if (!empty($job->company?->COMPANYMISSION))
                        <p class="mb-4 text-xs leading-relaxed text-[#52627a]">
                            {{ $job->company->COMPANYMISSION }}
                        </p>
                    @endif

                    <a href="{{ route('jobs.index', ['company' => $job->COMPANYID]) }}"
                       class="mt-2 inline-flex w-full items-center justify-center rounded-full border border-brand px-4 py-2 text-xs font-bold text-brand transition hover:bg-brand hover:text-white">
                        More Jobs at This Company
                    </a>
                </div>

                {{-- Related Jobs --}}
                @if ($relatedJobs->isNotEmpty())
                    <div class="rounded-[16px] border border-[#e9eef6] bg-white px-6 py-[22px] shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
                        <h5 class="mb-3 font-head text-base font-bold text-[#142b4d]">Related Jobs</h5>
                        <div class="divide-y divide-line">
                            @foreach ($relatedJobs as $related)
                                <div class="py-2.5 first:pt-0 last:pb-0">
                                    <a href="{{ route('jobs.show', $related) }}"
                                       class="block text-sm font-bold text-[#152b4b] transition-colors hover:text-brand">
                                        {{ $related->OCCUPATIONTITLE }}
                                    </a>
                                    <small class="text-xs text-muted">{{ $related->company->COMPANYNAME ?? '' }}</small>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection