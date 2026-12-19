@extends('layouts.app')

@section('title', $job->OCCUPATIONTITLE . ' — ERIS')

@section('content')
@php
    $displayLocation = !empty($job->LOCATION) ? $job->LOCATION : ($job->company->COMPANYADDRESS ?? '');
    $ageDisplay = 'Any';
    if (!is_null($job->AGE_MIN) && !is_null($job->AGE_MAX)) {
        $ageDisplay = $job->AGE_MIN . ' - ' . $job->AGE_MAX . ' yrs';
    } elseif (!is_null($job->AGE_MIN)) {
        $ageDisplay = $job->AGE_MIN . '+ yrs';
    } elseif (!is_null($job->AGE_MAX)) {
        $ageDisplay = 'Up to ' . $job->AGE_MAX . ' yrs';
    }
@endphp

<section class="bg-[#f8faff] bg-[linear-gradient(to_right,rgba(23,105,232,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.03)_1px,transparent_1px)] bg-size-[42px_42px] pt-28 pb-14.5 md:pt-32 md:pb-17 lg:pt-36 lg:pb-21.25">
    <div class="container">
        {{-- Back Link --}}
        <div class="mb-6">
            <a href="{{ route('jobs.index') }}"
               class="group inline-flex items-center text-[13px] font-extrabold text-brand transition-colors hover:text-brand-dark">
                <i class="fa-solid fa-arrow-left mr-1.5 transition-transform duration-200 group-hover:-translate-x-1"></i>
                Back to All Jobs
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3.5 text-sm font-medium text-rose-800">
                <i class="fa-solid fa-circle-exclamation mr-2 text-rose-600"></i> {{ $errors->first() }}
            </div>
        @endif

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            {{-- Left Column: Job Details Card --}}
            <div class="lg:col-span-8">
                <div class="rounded-2xl border border-[#e9eef6] bg-white px-6 py-6.5 shadow-[0_8px_24px_rgba(19,43,80,0.04)] sm:px-8">
                    {{-- Header Row --}}
                    <div class="mb-5 flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <span class="mb-2.5 inline-block rounded-full border border-[#d1f2e4] bg-[#e8f8f1] px-2.5 py-1 text-[11px] font-bold text-[#15976b]">
                                {{ $job->CATEGORY }}
                            </span>
                            <h1 class="mb-1.5 font-head text-6.5 font-extrabold leading-tight tracking-[-0.8px] text-[#142b4d] sm:text-8">
                                {{ $job->OCCUPATIONTITLE }}
                            </h1>
                            <div class="text-[13px] text-muted">
                                <i class="fa-solid fa-building mr-1 text-brand"></i>
                                {{ $job->company->COMPANYNAME ?? 'Unknown Company' }}
                                @if (!empty($displayLocation))
                                    <span class="mx-1.5">&middot;</span>
                                    <i class="fa-solid fa-location-dot mr-1 text-brand"></i>
                                    {{ $displayLocation }}
                                @endif
                            </div>
                        </div>

                        <div class="lg:text-right">
                            @if ($job->IS_NEGOTIABLE && (float) $job->SALARIES <= 0)
                                <div class="font-head text-xl font-extrabold text-brand">
                                    Negotiable
                                </div>
                            @else
                                <div class="font-head text-2xl font-extrabold text-brand">
                                    {{ number_format((float) $job->SALARIES, 0) }}
                                </div>
                            @endif
                            <small class="text-xs font-medium text-muted">
                                Salary{{ $job->IS_NEGOTIABLE ? ' · Negotiable' : '' }}
                            </small>
                        </div>
                    </div>

                    <hr class="my-5 border-line">

                    {{-- Key Metadata Grid --}}
                    <div class="mb-7 grid grid-cols-2 gap-4 rounded-xl border border-[#eef2f8] bg-[#fafcff] p-4 sm:grid-cols-3 lg:grid-cols-4">
                        <div>
                            <small class="mb-0.5 block text-[11px] font-medium text-muted">Vacancies</small>
                            <strong class="font-head text-sm font-bold text-[#152b4b]">{{ $job->REQ_NO_EMPLOYEES }}</strong>
                        </div>
                        <div>
                            <small class="mb-0.5 block text-[11px] font-medium text-muted">Duration</small>
                            <strong class="font-head text-sm font-bold text-[#152b4b]">{{ $job->DURATION_EMPLOYEMENT }}</strong>
                        </div>
                        <div>
                            <small class="mb-0.5 block text-[11px] font-medium text-muted">Experience</small>
                            <strong class="font-head text-sm font-bold text-[#152b4b]">{{ !empty($job->EXPERIENCE) ? $job->EXPERIENCE : 'Not specified' }}</strong>
                        </div>
                        <div>
                            <small class="mb-0.5 block text-[11px] font-medium text-muted">Preferred Age</small>
                            <strong class="font-head text-sm font-bold text-[#152b4b]">{{ $ageDisplay }}</strong>
                        </div>
                        <div>
                            <small class="mb-0.5 block text-[11px] font-medium text-muted">Location</small>
                            <strong class="font-head text-sm font-bold text-[#152b4b]">{{ !empty($displayLocation) ? $displayLocation : 'N/A' }}</strong>
                        </div>
                        <div>
                            <small class="mb-0.5 block text-[11px] font-medium text-muted">Preferred Sex</small>
                            <strong class="font-head text-sm font-bold text-[#152b4b]">{{ $job->PREFEREDSEX }}</strong>
                        </div>
                        <div>
                            <small class="mb-0.5 block text-[11px] font-medium text-muted">Date Posted</small>
                            <strong class="font-head text-sm font-bold text-[#152b4b]">{{ $job->DATEPOSTED?->format('M d, Y') ?? 'N/A' }}</strong>
                        </div>
                        <div>
                            <small class="mb-0.5 block text-[11px] font-medium text-muted">Deadline</small>
                            <strong class="font-head text-sm font-bold text-[#152b4b]">{{ $job->DEADLINE?->format('M d, Y') ?? 'Open' }}</strong>
                        </div>
                    </div>

                    {{-- Job Description --}}
                    <h5 class="mb-2 font-head text-base font-bold text-[#142b4d]">Job Description</h5>
                    <p class="whitespace-pre-line text-3.5 leading-[1.75] text-[#52627a]">{{ $job->JOBDESCRIPTION }}</p>

                    {{-- Qualifications --}}
                    <h5 class="mb-2 mt-6 font-head text-base font-bold text-[#142b4d]">Qualifications &amp; Work Experience</h5>
                    <p class="whitespace-pre-line text-3.5 leading-[1.75] text-[#52627a]">{{ $job->QUALIFICATION_WORKEXPERIENCE }}</p>

                    {{-- Sector / Vacancy --}}
                    @if (!empty($job->SECTOR_VACANCY))
                        <h5 class="mb-2 mt-6 font-head text-base font-bold text-[#142b4d]">Sector / Vacancy</h5>
                        <p class="text-3.5 leading-[1.75] text-[#52627a]">{{ $job->SECTOR_VACANCY }}</p>
                    @endif
                </div>
            </div>

            {{-- Right Column: Apply Card, Company Card & Related Jobs --}}
            <div class="space-y-6 lg:col-span-4">
                {{-- Apply for This Position Card --}}
                @php
                    $isJobOpen = $job->isVisibleOnPortal();
                    $applicantId = session('applicant_id');
                    $existingApplication = $applicantId
                        ? \App\Models\JobRegistration::where('JOBID', $job->JOBID)->where('APPLICANTID', $applicantId)->first()
                        : null;
                @endphp

                <div class="rounded-2xl border border-[#dce6f7] bg-white px-6 py-6 shadow-[0_10px_28px_rgba(23,105,232,0.08)]">
                    <span class="inline-block rounded-full bg-brand-soft px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-brand">
                        Job Application
                    </span>
                    <h5 class="mt-1.5 font-head text-base font-extrabold text-[#142b4d]">Apply for This Position</h5>

                    @if (!$isJobOpen)
                        <div class="mt-3 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-xs font-medium text-amber-800">
                            <i class="fa-solid fa-circle-info mr-1.5"></i>
                            This vacancy is currently closed and not accepting new applications.
                        </div>
                    @else
                        {{-- 1. ERIS Portal Application Status / Apply Button --}}
                        @if ($job->allowsPortalApply())
                            @if ($applicantId)
                                @if ($existingApplication)
                                    @php
                                        $isPending = $existingApplication->isPending();
                                        $isApproved = $existingApplication->isApproved();
                                    @endphp
                                    <div class="mt-3 rounded-xl border border-emerald-200 bg-emerald-50/80 p-4">
                                        <div class="flex items-center gap-2 text-xs font-extrabold text-emerald-800">
                                            <i class="fa-solid fa-circle-check text-emerald-600"></i>
                                            <span>Already Applied</span>
                                        </div>
                                        <p class="mt-1 text-xs text-slate-600">
                                            Applied on {{ $existingApplication->REGISTRATIONDATE?->format('M d, Y') ?? 'N/A' }} &middot;
                                            Status:
                                            <strong class="{{ $isPending ? 'text-amber-700' : ($isApproved ? 'text-emerald-700' : 'text-rose-700') }}">
                                                {{ $isPending ? 'Pending Review' : ($isApproved ? 'Approved' : 'Declined') }}
                                            </strong>
                                        </p>
                                        <p class="mt-1 text-[11px] text-slate-500">
                                            Applications are locked after submission and cannot be edited.
                                        </p>
                                        <a href="{{ route('applicant.dashboard') }}"
                                           class="mt-3 inline-flex w-full items-center justify-center rounded-full bg-brand px-4 py-2 text-xs font-bold text-white transition hover:bg-brand-dark">
                                            View in My Applications
                                        </a>
                                    </div>
                                @else
                                    <p class="mt-1.5 text-xs leading-relaxed text-muted">
                                        Applying as <strong class="text-[#152b4b]">{{ session('applicant_name') }}</strong>. Continue to attach your CV and write a cover letter.
                                    </p>

                                    <a href="{{ route('jobs.apply.create', $job) }}"
                                       class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-full bg-brand px-5 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e824] transition hover:bg-brand-dark">
                                        <i class="fa-solid fa-paper-plane"></i>
                                        <span>Apply Now</span>
                                    </a>
                                @endif
                            @elseif (session()->has('company_id') || session()->has('admin_user_id'))
                                <p class="mt-2 text-xs leading-relaxed text-muted">
                                    You are currently signed in with an Employer or Admin account. Only Applicant accounts can submit applications.
                                </p>
                                <a href="{{ route('admin.jobs.index') }}"
                                   class="mt-3 inline-flex w-full items-center justify-center rounded-full border border-indigo-200 bg-indigo-50 px-4 py-2 text-xs font-bold text-indigo-700 transition hover:bg-indigo-100">
                                    Manage Vacancies in Panel
                                </a>
                            @else
                                <p class="mt-1.5 text-xs leading-relaxed text-muted">
                                    Sign in with your Applicant account or create one in seconds to attach your CV, write a cover letter, and apply.
                                </p>

                                <div class="mt-4 space-y-2.5">
                                    <a href="{{ route('jobs.apply.create', $job) }}"
                                       class="inline-flex w-full items-center justify-center rounded-full bg-brand px-5 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e824] transition hover:bg-brand-dark">
                                        <i class="fa-solid fa-right-to-bracket mr-1.5"></i> Sign In to Apply
                                    </a>
                                    <a href="{{ route('register', ['role' => 'applicant']) }}"
                                       class="inline-flex w-full items-center justify-center rounded-full border border-line bg-white px-5 py-2.5 text-xs font-bold text-[#152b4b] transition hover:border-brand hover:text-brand">
                                        <i class="fa-solid fa-user-plus mr-1.5 text-brand"></i> Create Applicant Account
                                    </a>
                                </div>
                            @endif
                        @endif

                        {{-- 2. External Company Apply Link --}}
                        @if (!empty($job->APPLY_URL))
                            <div class="{{ $job->allowsPortalApply() ? 'mt-4 border-t border-line pt-4' : 'mt-3' }}">
                                <p class="mb-2 text-[11px] font-bold uppercase tracking-wider text-muted">
                                    Company Career Portal
                                </p>
                                <a href="{{ $job->APPLY_URL }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-brand bg-white px-5 py-2.5 text-xs font-bold text-brand transition hover:bg-brand hover:text-white">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    <span>Apply on Company Website</span>
                                </a>
                            </div>
                        @endif

                        {{-- 3. Apply via Email --}}
                        @if (!empty($job->APPLY_EMAIL))
                            <div class="{{ ($job->allowsPortalApply() || !empty($job->APPLY_URL)) ? 'mt-4 border-t border-line pt-4' : 'mt-3' }}">
                                <p class="mb-1.5 text-[11px] font-bold uppercase tracking-wider text-muted">
                                    Apply via Email
                                </p>
                                <p class="mb-2.5 text-xs text-slate-600">
                                    Send your CV directly to <strong class="text-[#152b4b] select-all">{{ $job->APPLY_EMAIL }}</strong>
                                </p>
                                <a href="mailto:{{ $job->APPLY_EMAIL }}?subject={{ rawurlencode('Application for ' . $job->OCCUPATIONTITLE) }}"
                                   class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-[#dce4f0] bg-slate-50 px-5 py-2.5 text-xs font-bold text-[#152b4b] transition hover:border-brand hover:bg-brand-soft hover:text-brand">
                                    <i class="fa-regular fa-envelope"></i>
                                    <span>Send CV by Email</span>
                                </a>
                            </div>
                        @endif
                    @endif
                </div>

                {{-- About the Company --}}
                <div class="rounded-2xl border border-[#e9eef6] bg-white px-6 py-5.5 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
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
                    <div class="rounded-2xl border border-[#e9eef6] bg-white px-6 py-5.5 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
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