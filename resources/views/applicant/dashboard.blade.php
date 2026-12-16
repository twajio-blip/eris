@extends('layouts.app')

@php
    $fullName = trim($applicant->FNAME . ' ' . ($applicant->MNAME ? $applicant->MNAME . ' ' : '') . $applicant->LNAME);
@endphp

@section('title', 'My Applications — ERIS')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
    {{-- Header Banner --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-[#e5ecf6] bg-white p-6 shadow-[0_12px_32px_rgba(19,43,80,0.05)]">
        <div class="flex items-center gap-4">
            <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-[#267df3] to-[#0753c9] text-xl font-extrabold text-white shadow-md shadow-brand/20">
                {{ strtoupper(substr($applicant->FNAME ?: 'A', 0, 1)) }}
            </span>
            <div>
                <span class="inline-block rounded-full bg-brand-soft px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-brand">
                    Candidate Workspace
                </span>
                <h1 class="mt-1 font-head text-xl font-extrabold text-[#152b4b] sm:text-2xl">
                    {{ $fullName ?: $applicant->USERNAME }}
                </h1>
                <p class="mt-0.5 text-xs text-muted">
                    {{ $applicant->DEGREE ?: 'Applicant' }}
                    @if ($applicant->EMAILADDRESS)
                        • {{ $applicant->EMAILADDRESS }}
                    @endif
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('applicant.cv.index') }}"
               class="inline-flex items-center gap-2 rounded-full border border-[#dce4f0] bg-white px-5 py-2.5 text-xs font-bold text-[#152b4b] transition hover:border-brand hover:text-brand">
                <i class="fa-regular fa-file-lines text-brand"></i>
                <span>My CV Builder</span>
            </a>
            <a href="{{ route('jobs.index') }}"
               class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span>Browse Open Jobs</span>
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            <i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i> {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
            <i class="fa-solid fa-circle-exclamation mr-2 text-rose-600"></i> {{ $errors->first() }}
        </div>
    @endif

    {{-- Stat Cards --}}
    <div class="mb-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
            <span class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Total Applied</span>
            <p class="mt-1 font-head text-2xl font-extrabold text-[#152b4b]">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
            <span class="text-[11px] font-extrabold uppercase tracking-wider text-amber-600">Pending Review</span>
            <p class="mt-1 font-head text-2xl font-extrabold text-amber-600">{{ $stats['pending'] }}</p>
        </div>
        <div class="rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
            <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-600">Approved</span>
            <p class="mt-1 font-head text-2xl font-extrabold text-emerald-600">{{ $stats['approved'] }}</p>
        </div>
        <div class="rounded-2xl border border-[#e9eef6] bg-white p-4 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
            <span class="text-[11px] font-extrabold uppercase tracking-wider text-rose-600">Declined</span>
            <p class="mt-1 font-head text-2xl font-extrabold text-rose-600">{{ $stats['declined'] }}</p>
        </div>
    </div>

    {{-- Applications History Table --}}
    <div class="mb-8 overflow-hidden rounded-2xl border border-[#e9eef6] bg-white shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        <div class="border-b border-line px-6 py-4">
            <h2 class="font-head text-base font-extrabold text-[#152b4b]">My Job Applications</h2>
            <p class="mt-0.5 text-xs text-muted">Track employer decisions, HR feedback, and submitted CVs.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm">
                <thead class="border-b border-line bg-slate-50/90 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                    <tr>
                        <th class="px-5 py-3">Position & Company</th>
                        <th class="px-5 py-3">Applied Date</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Employer Remarks</th>
                        <th class="px-5 py-3 text-right">Submitted CV</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line text-ink">
                    @if ($registrations->isEmpty())
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-muted">
                                You haven't applied to any vacancies yet.
                                <a href="{{ route('jobs.index') }}" class="ml-1 font-bold text-brand hover:underline">Explore open jobs</a>
                            </td>
                        </tr>
                    @else
                        @foreach($registrations as $reg)
                            @php
                                $isPending = $reg->isPending();
                                $isApproved = $reg->isApproved();
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    @if ($reg->job)
                                        <a href="{{ route('jobs.show', $reg->job) }}" class="font-bold text-[#152b4b] hover:text-brand">
                                            {{ $reg->job->OCCUPATIONTITLE }}
                                        </a>
                                    @else
                                        <span class="font-bold text-slate-500">Closed / Removed Vacancy</span>
                                    @endif
                                    <div class="mt-0.5 text-xs font-semibold text-muted">
                                        {{ $reg->company->COMPANYNAME ?? 'Company N/A' }}
                                    </div>
                                </td>

                                <td class="px-5 py-3.5 text-xs text-muted">
                                    {{ $reg->REGISTRATIONDATE?->format('M d, Y') ?? 'N/A' }}
                                </td>

                                <td class="px-5 py-3.5">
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
                                </td>

                                <td class="px-5 py-3.5 text-xs text-slate-600">
                                    {{ $reg->REMARKS ?: 'Awaiting employer review' }}
                                </td>

                                <td class="px-5 py-3.5 text-right">
                                    @if ($reg->attachment && $reg->attachment->FILE_LOCATION)
                                        <a href="{{ route('applicant.applications.cv', $reg) }}"
                                           class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-white px-3 py-1.5 text-xs font-bold text-brand transition hover:border-brand hover:bg-brand-soft/40">
                                            <i class="fa-solid fa-file-arrow-down"></i>
                                            <span>Download CV</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-muted">No file</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    {{-- Profile Strength Bar --}}
    @php
        $strengthPct = $profileStrength['percentage'] ?? 0;
        $strengthColor = $strengthPct === 100
            ? 'bg-emerald-500'
            : ($strengthPct >= 50 ? 'bg-brand' : 'bg-amber-500');
        $strengthBadge = $strengthPct === 100
            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
            : ($strengthPct >= 50 ? 'bg-brand-soft text-brand border-[#dbe7ff]' : 'bg-amber-50 text-amber-700 border-amber-200');

        $initialStep = (int) session('active_step', old('active_step', 1));
        $initialFullView = ($errors->any() || session()->has('active_step'))
            ? (bool) session('view_full_profile', false)
            : (bool) session('view_full_profile', true);

        $rawEducation = old('education', is_array($applicant->EDUCATION_HISTORY) ? $applicant->EDUCATION_HISTORY : []);
        if (empty($rawEducation)) {
            $rawEducation = [['level' => '', 'degree' => '', 'institution' => '', 'board' => '', 'passing_year' => '', 'result' => '']];
        }
    @endphp

    <div class="mb-8 rounded-2xl border border-[#e5ecf6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)]">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2.5">
                    <h2 class="font-head text-base font-extrabold text-[#152b4b]">Profile Strength</h2>
                    <span class="rounded-full border px-2.5 py-0.5 text-xs font-extrabold {{ $strengthBadge }}">
                        {{ $strengthPct }}% Complete
                    </span>
                </div>
                <p class="mt-0.5 text-xs text-muted">
                    @if ($strengthPct === 100)
                        Your candidate profile is 100% complete and ready for employers!
                    @else
                        Complete {{ count($profileStrength['missing']) }} more {{ \Illuminate\Support\Str::plural('item', count($profileStrength['missing'])) }} to reach 100% ({{ $profileStrength['completed'] }}/{{ $profileStrength['total'] }} completed).
                    @endif
                </p>
            </div>

            <div class="flex items-center gap-2">
                <button type="button"
                        id="toggle_full_profile_btn"
                        onclick="toggleProfileView()"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#dce4f0] bg-white px-4 py-2 text-xs font-bold text-[#152b4b] transition hover:border-brand hover:text-brand">
                    <i class="fa-regular fa-id-card"></i>
                    <span id="toggle_full_profile_label">{{ $initialFullView ? 'Edit Step-by-Step' : 'View Full Profile' }}</span>
                </button>
            </div>
        </div>

        {{-- Progress Bar --}}
        <div class="mt-4 h-3 w-full overflow-hidden rounded-full bg-[#edf2fa]">
            <div class="h-full rounded-full transition-all duration-500 {{ $strengthColor }}"
                 style="width: {{ $strengthPct }}%"></div>
        </div>

        {{-- Missing Items --}}
        @if (!empty($profileStrength['missing']))
            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-muted">Missing for 100%:</span>
                @foreach ($profileStrength['missing'] as $item)
                    <button type="button"
                            onclick="jumpToProfileStep({{ $item['step'] }})"
                            class="inline-flex cursor-pointer items-center gap-1 rounded-full border border-amber-200 bg-amber-50/70 px-2.5 py-1 text-[11px] font-semibold text-amber-800 transition hover:border-brand hover:bg-brand-soft hover:text-brand">
                        <i class="fa-solid fa-plus text-[9px]"></i>
                        <span>{{ $item['label'] }}</span>
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Full Information Summary View --}}
    <div id="full_profile_view" class="{{ $initialFullView ? '' : 'hidden' }} mb-8 rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)] sm:p-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-line pb-5">
            <div class="flex items-center gap-4">
                <div class="grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-2xl border border-[#dce4f0] bg-[#fafcff]">
                    @if (!empty($applicant->APPLICANTPHOTO))
                        <img src="{{ asset($applicant->APPLICANTPHOTO) }}" alt="{{ $fullName }}" class="h-full w-full object-cover">
                    @else
                        <span class="font-head text-xl font-extrabold text-brand">{{ strtoupper(substr($applicant->FNAME ?: 'A', 0, 1)) }}</span>
                    @endif
                </div>
                <div>
                    <h2 class="font-head text-lg font-extrabold text-[#152b4b]">{{ $fullName ?: $applicant->USERNAME }}</h2>
                    <p class="text-xs text-muted">{{ $applicant->DEGREE ?: 'Candidate' }} • {{ $applicant->EMAILADDRESS }}</p>
                </div>
            </div>

            <button type="button"
                    onclick="showWizardView(1)"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-brand px-5 py-2 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
                <i class="fa-solid fa-pen-to-square"></i> Edit Profile
            </button>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Basic & Family Details --}}
            <div class="rounded-xl border border-[#edf2f8] bg-[#fafcff] p-5">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="font-head text-xs font-extrabold uppercase tracking-wider text-brand">1. Basic &amp; Family Info</h3>
                    <button type="button" onclick="showWizardView(1)" class="cursor-pointer text-[11px] font-bold text-brand hover:underline">Edit</button>
                </div>
                <dl class="grid grid-cols-2 gap-x-4 gap-y-2.5 text-xs">
                    <div><dt class="text-muted">Full Name</dt><dd class="font-semibold text-[#152b4b]">{{ $fullName ?: '—' }}</dd></div>
                    <div><dt class="text-muted">Father's Name</dt><dd class="font-semibold text-[#152b4b]">{{ $applicant->FATHER_NAME ?: '—' }}</dd></div>
                    <div><dt class="text-muted">Mother's Name</dt><dd class="font-semibold text-[#152b4b]">{{ $applicant->MOTHER_NAME ?: '—' }}</dd></div>
                    <div><dt class="text-muted">Date of Birth</dt><dd class="font-semibold text-[#152b4b]">{{ $applicant->BIRTHDATE?->format('M d, Y') ?: '—' }} @if($applicant->AGE) ({{ $applicant->AGE }} yrs) @endif</dd></div>
                    <div><dt class="text-muted">Gender / Civil Status</dt><dd class="font-semibold text-[#152b4b]">{{ $applicant->SEX ?: '—' }} / {{ $applicant->CIVILSTATUS ?: '—' }}</dd></div>
                    <div><dt class="text-muted">Religion</dt><dd class="font-semibold text-[#152b4b]">{{ $applicant->RELIGION ?: '—' }}</dd></div>
                    <div><dt class="text-muted">Blood Group</dt><dd class="font-semibold text-[#152b4b]">{{ $applicant->BLOOD_GROUP ?: '—' }}</dd></div>
                    <div><dt class="text-muted">Nationality</dt><dd class="font-semibold text-[#152b4b]">{{ $applicant->NATIONALITY ?: '—' }}</dd></div>
                    <div><dt class="text-muted">Birthplace</dt><dd class="font-semibold text-[#152b4b]">{{ $applicant->BIRTHPLACE ?: '—' }}</dd></div>
                    <div><dt class="text-muted">National ID</dt><dd class="font-semibold text-[#152b4b]">{{ $applicant->NATIONALID ?: '—' }}</dd></div>
                </dl>
            </div>

            {{-- Contact & Address Details --}}
            <div class="rounded-xl border border-[#edf2f8] bg-[#fafcff] p-5">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="font-head text-xs font-extrabold uppercase tracking-wider text-brand">2. Contact &amp; Address Info</h3>
                    <button type="button" onclick="showWizardView(2)" class="cursor-pointer text-[11px] font-bold text-brand hover:underline">Edit</button>
                </div>
                <dl class="space-y-2.5 text-xs">
                    <div class="grid grid-cols-2 gap-4">
                        <div><dt class="text-muted">Email</dt><dd class="font-semibold text-[#152b4b]">{{ $applicant->EMAILADDRESS ?: '—' }}</dd></div>
                        <div><dt class="text-muted">Phone</dt><dd class="font-semibold text-[#152b4b]">{{ $applicant->CONTACTNO ?: '—' }}</dd></div>
                    </div>
                    <div><dt class="text-muted">Present Address</dt><dd class="font-semibold text-[#152b4b]">{{ $applicant->ADDRESS ?: '—' }}</dd></div>
                    <div><dt class="text-muted">Permanent Address</dt><dd class="font-semibold text-[#152b4b]">{{ $applicant->PERMANENT_ADDRESS ?: '—' }}</dd></div>
                    <div class="grid grid-cols-2 gap-4">
                        <div><dt class="text-muted">Emergency Contact</dt><dd class="font-semibold text-[#152b4b]">{{ $applicant->EMERGENCY_CONTACT_NAME ?: '—' }}</dd></div>
                        <div><dt class="text-muted">Emergency Phone</dt><dd class="font-semibold text-[#152b4b]">{{ $applicant->EMERGENCY_CONTACT_NO ?: '—' }}</dd></div>
                    </div>
                </dl>
            </div>

            {{-- Full Education Info --}}
            <div class="rounded-xl border border-[#edf2f8] bg-[#fafcff] p-5 lg:col-span-2">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="font-head text-xs font-extrabold uppercase tracking-wider text-brand">3. Education History (Highest: {{ $applicant->DEGREE ?: '—' }})</h3>
                    <button type="button" onclick="showWizardView(3)" class="cursor-pointer text-[11px] font-bold text-brand hover:underline">Edit</button>
                </div>
                @php $eduList = is_array($applicant->EDUCATION_HISTORY) ? $applicant->EDUCATION_HISTORY : []; @endphp
                @if (!empty($eduList))
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left text-xs">
                            <thead class="border-b border-line text-[11px] font-bold uppercase text-muted">
                                <tr>
                                    <th class="py-2 pr-4">Level</th>
                                    <th class="py-2 pr-4">Degree / Major</th>
                                    <th class="py-2 pr-4">Institution</th>
                                    <th class="py-2 pr-4">Board / Univ.</th>
                                    <th class="py-2 pr-4">Year</th>
                                    <th class="py-2">Result</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @foreach ($eduList as $edu)
                                    <tr>
                                        <td class="py-2.5 pr-4 font-bold text-[#152b4b]">{{ $edu['level'] ?: '—' }}</td>
                                        <td class="py-2.5 pr-4">{{ $edu['degree'] ?: '—' }}</td>
                                        <td class="py-2.5 pr-4">{{ $edu['institution'] ?: '—' }}</td>
                                        <td class="py-2.5 pr-4">{{ $edu['board'] ?: '—' }}</td>
                                        <td class="py-2.5 pr-4">{{ $edu['passing_year'] ?: '—' }}</td>
                                        <td class="py-2.5 font-semibold text-brand">{{ $edu['result'] ?: '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-xs text-muted">No detailed education records added yet.</p>
                @endif
            </div>

            {{-- Skills, Experience & Links --}}
            <div class="rounded-xl border border-[#edf2f8] bg-[#fafcff] p-5 lg:col-span-2">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="font-head text-xs font-extrabold uppercase tracking-wider text-brand">4. Skills, Experience &amp; Other Info</h3>
                    <button type="button" onclick="showWizardView(4)" class="cursor-pointer text-[11px] font-bold text-brand hover:underline">Edit</button>
                </div>
                <div class="grid grid-cols-1 gap-4 text-xs sm:grid-cols-2">
                    <div>
                        <dt class="text-muted">Skills</dt>
                        <dd class="mt-1 whitespace-pre-line font-semibold text-[#152b4b]">{{ $applicant->SKILLS ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted">Experience Summary</dt>
                        <dd class="mt-1 whitespace-pre-line font-semibold text-[#152b4b]">{{ $applicant->EXPERIENCE_SUMMARY ?: '—' }}</dd>
                    </div>
                    @if ($applicant->PORTFOLIO_URL)
                        <div class="sm:col-span-2">
                            <dt class="text-muted">Portfolio / LinkedIn</dt>
                            <dd class="mt-1"><a href="{{ $applicant->PORTFOLIO_URL }}" target="_blank" rel="noopener noreferrer" class="font-bold text-brand hover:underline">{{ $applicant->PORTFOLIO_URL }}</a></dd>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Step-by-Step Profile Wizard --}}
    <form id="profile_wizard_form"
          action="{{ route('applicant.profile.update') }}"
          method="POST"
          enctype="multipart/form-data"
          class="{{ $initialFullView ? 'hidden' : '' }} rounded-2xl border border-[#e9eef6] bg-white p-6 shadow-[0_8px_24px_rgba(19,43,80,0.04)] sm:p-8">
        @csrf
        @method('PUT')
        <input type="hidden" name="active_step" id="active_step_input" value="{{ $initialStep }}">
        <input type="hidden" name="save_action" id="save_action_input" value="save">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-head text-base font-extrabold text-[#152b4b]">Complete Your Candidate Profile</h2>
                <p class="mt-0.5 text-xs text-muted">Fill in each step so employers have everything they need to evaluate you.</p>
            </div>
        </div>

        {{-- Step Tabs --}}
        <div class="mt-6 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
            @foreach ([1 => 'Basic & Family', 2 => 'Contact & Address', 3 => 'Full Education', 4 => 'Skills & Others'] as $stepNum => $stepTitle)
                <button type="button"
                        data-step-tab="{{ $stepNum }}"
                        onclick="goToStep({{ $stepNum }})"
                        class="step-tab flex cursor-pointer items-center gap-2.5 rounded-xl border px-3.5 py-2.5 text-left transition">
                    <span class="step-num grid h-6 w-6 shrink-0 place-items-center rounded-full text-[11px] font-extrabold">
                        {{ $stepNum }}
                    </span>
                    <span class="truncate text-xs font-bold">{{ $stepTitle }}</span>
                </button>
            @endforeach
        </div>

        {{-- STEP 1: Basic & Family Info --}}
        <div data-step-panel="1" class="step-panel mt-6 space-y-5">
            {{-- Profile Photo --}}
            <div class="flex flex-wrap items-center gap-4 rounded-xl border border-[#dce4f0] bg-[#fafcff] p-4">
                <div class="grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-full border border-[#dce4f0] bg-white">
                    @if (!empty($applicant->APPLICANTPHOTO))
                        <img id="applicant_edit_photo_preview" src="{{ asset($applicant->APPLICANTPHOTO) }}" alt="{{ $applicant->FNAME }}" class="h-full w-full object-cover">
                        <i id="applicant_edit_photo_icon" class="fa-regular fa-user hidden text-xl text-slate-400"></i>
                    @else
                        <img id="applicant_edit_photo_preview" src="" alt="Profile photo preview" class="hidden h-full w-full object-cover">
                        <i id="applicant_edit_photo_icon" class="fa-regular fa-user text-xl text-slate-400"></i>
                    @endif
                </div>

                <div class="min-w-0 flex-1 space-y-1.5">
                    <label class="block text-xs font-bold text-[#152b4b]">Profile Photo</label>
                    <input type="file" name="APPLICANTPHOTO" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" onchange="previewApplicantPhoto(this)"
                           class="w-full cursor-pointer text-xs text-ink file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-brand-soft file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-brand hover:file:bg-blue-100">
                    <p class="text-[11px] text-muted">JPG, PNG, or WEBP up to 3 MB.</p>
                    @if (!empty($applicant->APPLICANTPHOTO))
                        <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs font-semibold text-rose-600">
                            <input type="checkbox" name="remove_photo" value="1" class="rounded border-slate-300 text-rose-600">
                            <span>Remove current photo</span>
                        </label>
                    @endif
                    @error('APPLICANTPHOTO') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">First Name *</label>
                    <input type="text" name="FNAME" value="{{ old('FNAME', $applicant->FNAME) }}" required maxlength="90"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Middle Name</label>
                    <input type="text" name="MNAME" value="{{ old('MNAME', $applicant->MNAME) }}" maxlength="90"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Last Name *</label>
                    <input type="text" name="LNAME" value="{{ old('LNAME', $applicant->LNAME) }}" required maxlength="90"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Father's Name</label>
                    <input type="text" name="FATHER_NAME" value="{{ old('FATHER_NAME', $applicant->FATHER_NAME) }}" maxlength="120" placeholder="Enter father's full name"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Mother's Name</label>
                    <input type="text" name="MOTHER_NAME" value="{{ old('MOTHER_NAME', $applicant->MOTHER_NAME) }}" maxlength="120" placeholder="Enter mother's full name"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Date of Birth *</label>
                    <input type="date" name="BIRTHDATE" value="{{ old('BIRTHDATE', $applicant->BIRTHDATE?->format('Y-m-d')) }}" required
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Birthplace</label>
                    <input type="text" name="BIRTHPLACE" value="{{ old('BIRTHPLACE', $applicant->BIRTHPLACE) }}" maxlength="255" placeholder="City / District"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Gender *</label>
                    <select name="SEX" required class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                        <option value="Male" @selected(old('SEX', $applicant->SEX) === 'Male')>Male</option>
                        <option value="Female" @selected(old('SEX', $applicant->SEX) === 'Female')>Female</option>
                        <option value="Other" @selected(old('SEX', $applicant->SEX) === 'Other')>Other</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Civil Status *</label>
                    <select name="CIVILSTATUS" required class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                        <option value="Single" @selected(old('CIVILSTATUS', $applicant->CIVILSTATUS) === 'Single')>Single</option>
                        <option value="Married" @selected(old('CIVILSTATUS', $applicant->CIVILSTATUS) === 'Married')>Married</option>
                        <option value="Widowed" @selected(old('CIVILSTATUS', $applicant->CIVILSTATUS) === 'Widowed')>Widowed</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Religion</label>
                    <select name="RELIGION" class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                        <option value="">Select Religion</option>
                        @foreach (['Islam', 'Hinduism', 'Christianity', 'Buddhism', 'Other'] as $rel)
                            <option value="{{ $rel }}" @selected(old('RELIGION', $applicant->RELIGION) === $rel)>{{ $rel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Blood Group</label>
                    <select name="BLOOD_GROUP" class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                        <option value="">Select Blood Group</option>
                        @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                            <option value="{{ $bg }}" @selected(old('BLOOD_GROUP', $applicant->BLOOD_GROUP) === $bg)>{{ $bg }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Nationality</label>
                    <input type="text" name="NATIONALITY" value="{{ old('NATIONALITY', $applicant->NATIONALITY) }}" maxlength="80" placeholder="e.g. Bangladeshi"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">National ID / NID</label>
                    <input type="text" name="NATIONALID" value="{{ old('NATIONALID', $applicant->NATIONALID) }}" maxlength="255" placeholder="NID / Passport number"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
            </div>
        </div>

        {{-- STEP 2: Contact & Address Info --}}
        <div data-step-panel="2" class="step-panel hidden mt-6 space-y-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Username *</label>
                    <input type="text" name="USERNAME" value="{{ old('USERNAME', $applicant->USERNAME) }}" required maxlength="90"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                    @error('USERNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Email Address *</label>
                    <input type="email" name="EMAILADDRESS" value="{{ old('EMAILADDRESS', $applicant->EMAILADDRESS) }}" required maxlength="90"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Phone Number *</label>
                    <input type="text" name="CONTACTNO" value="{{ old('CONTACTNO', $applicant->CONTACTNO) }}" required maxlength="90"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Present Address *</label>
                    <input type="text" id="present_address_input" name="ADDRESS" value="{{ old('ADDRESS', $applicant->ADDRESS) }}" required maxlength="255"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
                <div class="sm:col-span-2">
                    <div class="mb-1.5 flex items-center justify-between">
                        <label class="block text-xs font-bold text-[#152b4b]">Permanent Address</label>
                        <button type="button" onclick="copyPresentAddress()" class="cursor-pointer text-[11px] font-bold text-brand hover:underline">
                            Same as Present Address
                        </button>
                    </div>
                    <input type="text" id="permanent_address_input" name="PERMANENT_ADDRESS" value="{{ old('PERMANENT_ADDRESS', $applicant->PERMANENT_ADDRESS) }}" maxlength="255" placeholder="House, Road, Village/Area, District"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Emergency Contact Name</label>
                    <input type="text" name="EMERGENCY_CONTACT_NAME" value="{{ old('EMERGENCY_CONTACT_NAME', $applicant->EMERGENCY_CONTACT_NAME) }}" maxlength="120" placeholder="Parent / Spouse / Guardian"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Emergency Contact Number</label>
                    <input type="text" name="EMERGENCY_CONTACT_NO" value="{{ old('EMERGENCY_CONTACT_NO', $applicant->EMERGENCY_CONTACT_NO) }}" maxlength="50" placeholder="+880..."
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
            </div>
        </div>

        {{-- STEP 3: Full Education Info --}}
        <div data-step-panel="3" class="step-panel hidden mt-6 space-y-5">
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Highest Qualification / Degree *</label>
                <input type="text" name="DEGREE" value="{{ old('DEGREE', $applicant->DEGREE) }}" required maxlength="255" placeholder="e.g. B.Sc. in Computer Science"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
            </div>

            <div class="flex items-center justify-between border-t border-line pt-4">
                <div>
                    <h3 class="font-head text-sm font-extrabold text-[#152b4b]">Academic Degrees &amp; Qualifications</h3>
                    <p class="text-xs text-muted">Add SSC, HSC, Diploma, Bachelor's, Master's, or any certifications.</p>
                </div>
                <button type="button" onclick="addEducationRow()"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-[#dbe7ff] bg-brand-soft px-3.5 py-1.5 text-xs font-bold text-brand transition hover:bg-brand hover:text-white">
                    <i class="fa-solid fa-plus"></i> Add Education
                </button>
            </div>

            <div id="education_rows_container" class="space-y-4">
                @foreach ($rawEducation as $idx => $edu)
                    <div class="education-row rounded-xl border border-[#dce4f0] bg-[#fafcff] p-4">
                        <div class="mb-3 flex items-center justify-between">
                            <span class="text-xs font-extrabold text-brand">Education Entry</span>
                            <button type="button" onclick="removeEducationRow(this)" class="cursor-pointer text-xs font-bold text-rose-600 hover:underline">
                                <i class="fa-regular fa-trash-can mr-1"></i> Remove
                            </button>
                        </div>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <div>
                                <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Level / Exam</label>
                                <select name="education[{{ $idx }}][level]" class="w-full rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                                    <option value="">Select Level</option>
                                    @foreach (['SSC / O-Level', 'HSC / A-Level', 'Diploma', 'Bachelor / Honours', "Master's", 'PhD / Doctorate', 'Other'] as $lvl)
                                        <option value="{{ $lvl }}" @selected(($edu['level'] ?? '') === $lvl)>{{ $lvl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Degree / Group / Major</label>
                                <input type="text" name="education[{{ $idx }}][degree]" value="{{ $edu['degree'] ?? '' }}" placeholder="e.g. Science / CSE"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Institution / School / Univ.</label>
                                <input type="text" name="education[{{ $idx }}][institution]" value="{{ $edu['institution'] ?? '' }}" placeholder="Institution name"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Board / University</label>
                                <input type="text" name="education[{{ $idx }}][board]" value="{{ $edu['board'] ?? '' }}" placeholder="e.g. Dhaka / UGC"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Passing Year</label>
                                <input type="text" name="education[{{ $idx }}][passing_year]" value="{{ $edu['passing_year'] ?? '' }}" placeholder="e.g. 2024"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Result / GPA / CGPA</label>
                                <input type="text" name="education[{{ $idx }}][result]" value="{{ $edu['result'] ?? '' }}" placeholder="e.g. CGPA 3.75 / 4.00"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- STEP 4: Skills, Experience & Security --}}
        <div data-step-panel="4" class="step-panel hidden mt-6 space-y-4">
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Key Skills</label>
                <textarea name="SKILLS" rows="3" placeholder="e.g. Laravel, PHP, MySQL, Project Management, Communication..."
                          class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">{{ old('SKILLS', $applicant->SKILLS) }}</textarea>
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Work Experience Summary</label>
                <textarea name="EXPERIENCE_SUMMARY" rows="4" placeholder="Summarize previous roles, internships, responsibilities, and achievements (or write 'Fresher' if entry-level)..."
                          class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">{{ old('EXPERIENCE_SUMMARY', $applicant->EXPERIENCE_SUMMARY) }}</textarea>
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Portfolio / LinkedIn URL (Optional)</label>
                <input type="url" name="PORTFOLIO_URL" value="{{ old('PORTFOLIO_URL', $applicant->PORTFOLIO_URL) }}" placeholder="https://linkedin.com/in/..."
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
            </div>

            <div class="grid grid-cols-1 gap-4 border-t border-line pt-5 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">New Password (Optional)</label>
                    <input type="password" name="PASS" minlength="6" placeholder="Leave blank to keep current password"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Confirm New Password</label>
                    <input type="password" name="PASS_confirmation" minlength="6" placeholder="Re-enter new password"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                </div>
            </div>
        </div>

        {{-- Wizard Navigation Footer --}}
        <div class="mt-7 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-5">
            <button type="button"
                    id="wizard_prev_btn"
                    onclick="prevStep()"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-line px-5 py-2.5 text-xs font-bold text-muted transition hover:bg-slate-50">
                <i class="fa-solid fa-arrow-left"></i> Previous
            </button>

            <div class="ml-auto flex flex-wrap items-center gap-2.5">
                <button type="button"
                        onclick="submitWizard('save')"
                        class="cursor-pointer rounded-full border border-[#dce4f0] bg-white px-5 py-2.5 text-xs font-bold text-[#152b4b] transition hover:border-brand hover:text-brand">
                    Save Changes
                </button>

                <button type="button"
                        id="wizard_next_btn"
                        onclick="submitWizard('next')"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-brand px-6 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
                    Save &amp; Next <i class="fa-solid fa-arrow-right"></i>
                </button>

                <button type="button"
                        id="wizard_complete_btn"
                        onclick="submitWizard('complete')"
                        class="hidden inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-emerald-600 px-6 py-2.5 text-xs font-bold text-white shadow-[0_7px_16px_rgba(16,185,129,0.25)] transition hover:bg-emerald-700">
                    <i class="fa-solid fa-circle-check"></i> Save &amp; View Full Profile
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    let currentWizardStep = {{ $initialStep }};
    let educationIndex = {{ count($rawEducation) }};

    function goToStep(step) {
        currentWizardStep = Math.max(1, Math.min(4, step));
        document.getElementById('active_step_input').value = currentWizardStep;

        document.querySelectorAll('.step-panel').forEach(panel => {
            const panelStep = parseInt(panel.getAttribute('data-step-panel'), 10);
            panel.classList.toggle('hidden', panelStep !== currentWizardStep);
        });

        document.querySelectorAll('.step-tab').forEach(tab => {
            const tabStep = parseInt(tab.getAttribute('data-step-tab'), 10);
            const numBadge = tab.querySelector('.step-num');
            if (tabStep === currentWizardStep) {
                tab.className = 'step-tab flex cursor-pointer items-center gap-2.5 rounded-xl border border-brand bg-brand-soft px-3.5 py-2.5 text-left text-brand transition';
                numBadge.className = 'step-num grid h-6 w-6 shrink-0 place-items-center rounded-full bg-brand text-[11px] font-extrabold text-white';
            } else {
                tab.className = 'step-tab flex cursor-pointer items-center gap-2.5 rounded-xl border border-[#e5ecf6] bg-white px-3.5 py-2.5 text-left text-[#64748b] transition hover:border-brand/40';
                numBadge.className = 'step-num grid h-6 w-6 shrink-0 place-items-center rounded-full bg-[#eef3fa] text-[11px] font-extrabold text-[#475569]';
            }
        });

        document.getElementById('wizard_prev_btn').classList.toggle('invisible', currentWizardStep === 1);
        document.getElementById('wizard_next_btn').classList.toggle('hidden', currentWizardStep === 4);
        document.getElementById('wizard_complete_btn').classList.toggle('hidden', currentWizardStep !== 4);
    }

    function prevStep() {
        if (currentWizardStep > 1) {
            goToStep(currentWizardStep - 1);
        }
    }

    function submitWizard(action) {
        document.getElementById('save_action_input').value = action;
        const form = document.getElementById('profile_wizard_form');
        if (form.reportValidity()) {
            form.submit();
        }
    }

    function showWizardView(step = 1) {
        document.getElementById('full_profile_view').classList.add('hidden');
        document.getElementById('profile_wizard_form').classList.remove('hidden');
        document.getElementById('toggle_full_profile_label').textContent = 'View Full Profile';
        goToStep(step);
        document.getElementById('profile_wizard_form').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function toggleProfileView() {
        const fullView = document.getElementById('full_profile_view');
        const wizard = document.getElementById('profile_wizard_form');
        const label = document.getElementById('toggle_full_profile_label');
        const showingFull = !fullView.classList.contains('hidden');

        fullView.classList.toggle('hidden', showingFull);
        wizard.classList.toggle('hidden', !showingFull);
        label.textContent = showingFull ? 'View Full Profile' : 'Edit Step-by-Step';
    }

    function jumpToProfileStep(step) {
        showWizardView(step);
    }

    function copyPresentAddress() {
        const present = document.getElementById('present_address_input');
        const permanent = document.getElementById('permanent_address_input');
        if (present && permanent) {
            permanent.value = present.value;
        }
    }

    function addEducationRow() {
        const container = document.getElementById('education_rows_container');
        const idx = educationIndex++;
        const wrapper = document.createElement('div');
        wrapper.className = 'education-row rounded-xl border border-[#dce4f0] bg-[#fafcff] p-4';
        wrapper.innerHTML = `
            <div class="mb-3 flex items-center justify-between">
                <span class="text-xs font-extrabold text-brand">Education Entry</span>
                <button type="button" onclick="removeEducationRow(this)" class="cursor-pointer text-xs font-bold text-rose-600 hover:underline">
                    <i class="fa-regular fa-trash-can mr-1"></i> Remove
                </button>
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div>
                    <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Level / Exam</label>
                    <select name="education[${idx}][level]" class="w-full rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                        <option value="">Select Level</option>
                        <option value="SSC / O-Level">SSC / O-Level</option>
                        <option value="HSC / A-Level">HSC / A-Level</option>
                        <option value="Diploma">Diploma</option>
                        <option value="Bachelor / Honours">Bachelor / Honours</option>
                        <option value="Master's">Master's</option>
                        <option value="PhD / Doctorate">PhD / Doctorate</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Degree / Group / Major</label>
                    <input type="text" name="education[${idx}][degree]" placeholder="e.g. Science / CSE" class="w-full rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Institution / School / Univ.</label>
                    <input type="text" name="education[${idx}][institution]" placeholder="Institution name" class="w-full rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Board / University</label>
                    <input type="text" name="education[${idx}][board]" placeholder="e.g. Dhaka / UGC" class="w-full rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Passing Year</label>
                    <input type="text" name="education[${idx}][passing_year]" placeholder="e.g. 2024" class="w-full rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-bold text-[#152b4b]">Result / GPA / CGPA</label>
                    <input type="text" name="education[${idx}][result]" placeholder="e.g. CGPA 3.75 / 4.00" class="w-full rounded-xl border border-[#dce4f0] bg-white px-3 py-2 text-xs text-ink outline-none focus:border-brand">
                </div>
            </div>`;
        container.appendChild(wrapper);
    }

    function removeEducationRow(btn) {
        const rows = document.querySelectorAll('.education-row');
        if (rows.length > 1) {
            btn.closest('.education-row').remove();
        } else {
            btn.closest('.education-row').querySelectorAll('input, select').forEach(el => { el.value = ''; });
        }
    }

    function previewApplicantPhoto(input) {
        const preview = document.getElementById('applicant_edit_photo_preview');
        const icon = document.getElementById('applicant_edit_photo_icon');
        const file = input.files && input.files[0];
        if (!file || !preview || !icon) {
            return;
        }
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            icon.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }

    document.addEventListener('DOMContentLoaded', function () {
        goToStep(currentWizardStep);
    });
</script>
@endsection