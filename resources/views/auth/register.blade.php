@extends('layouts.app')

@php
    $activeRole = old('auth_role', request('role', 'applicant'));
    if (!in_array($activeRole, ['applicant', 'company'], true)) {
        $activeRole = 'applicant';
    }
@endphp

@section('title', 'Create Account — ERIS')

@section('content')
<div class="min-h-[calc(100vh-140px)] bg-[radial-gradient(circle_at_top,#eef4ff_0%,#f8faff_45%,#ffffff_100%)] px-4 py-10 sm:px-6 sm:py-12">
    <div class="mx-auto max-w-3xl">
        <div id="authRegisterCard"
             data-active-role="{{ $activeRole }}"
             class="overflow-hidden rounded-3xl border border-[#e5ecf6] bg-white shadow-[0_22px_55px_rgba(15,34,68,0.08)]">

            {{-- Top Role Switcher Tabs --}}
            <div class="grid grid-cols-2 gap-1.5 border-b border-line bg-slate-50/90 p-2">
                <button type="button"
                        id="reg-tab-applicant"
                        onclick="switchRegisterRole('applicant')"
                        class="flex cursor-pointer items-center justify-center gap-2 rounded-2xl px-4 py-3 text-xs font-extrabold transition sm:text-sm">
                    <i class="fa-solid fa-user-graduate"></i>
                    <span>Create Job Seeker Account</span>
                </button>

                <button type="button"
                        id="reg-tab-company"
                        onclick="switchRegisterRole('company')"
                        class="flex cursor-pointer items-center justify-center gap-2 rounded-2xl px-4 py-3 text-xs font-extrabold transition sm:text-sm">
                    <i class="fa-solid fa-building"></i>
                    <span>Register a Company</span>
                </button>
            </div>

            {{-- PANEL 1: JOB SEEKER (APPLICANT) REGISTRATION --}}
            <div id="panel-reg-applicant" class="p-6 sm:p-8">
                <form action="{{ route('applicant.register.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="auth_role" value="applicant">

                    {{-- Candidate Gradient Banner with Profile Photo Upload --}}
                    <div class="relative mb-6 overflow-hidden rounded-2xl bg-[linear-gradient(120deg,#1a63e8_0%,#2d57df_55%,#4349d8_100%)] p-5 text-white shadow-[0_12px_28px_rgba(26,99,232,0.22)] sm:p-6">
                        <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10"></div>
                        <div class="pointer-events-none absolute right-12 -bottom-12 h-32 w-32 rounded-full bg-white/10"></div>

                        <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-start gap-3.5">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white text-lg text-[#1d5ee6] shadow-sm">
                                    <i class="fa-solid fa-id-card-clip"></i>
                                </span>
                                <div>
                                    <span class="inline-block rounded-full bg-white/20 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white">
                                        Candidate Account
                                    </span>
                                    <h1 class="mt-1.5 font-head text-xl font-extrabold tracking-tight text-white">
                                        Register as a Job Seeker
                                    </h1>
                                    <p class="mt-0.5 text-xs leading-relaxed text-blue-100">
                                        Build your candidate profile once and apply to verified employers across ERIS.
                                    </p>
                                </div>
                            </div>

                            {{-- Profile Photo Upload Trigger --}}
                            <label for="applicant_photo_input"
                                   class="group flex shrink-0 cursor-pointer flex-col items-center gap-1.5 self-start sm:self-center">
                                <div class="relative grid h-14 w-14 place-items-center overflow-hidden rounded-full border-2 border-dashed border-white/60 bg-white/15 text-white transition group-hover:border-white group-hover:bg-white/25">
                                    <img id="applicant_photo_preview" src="" alt="Profile preview" class="hidden h-full w-full object-cover">
                                    <i id="applicant_photo_icon" class="fa-solid fa-plus text-sm"></i>
                                </div>
                                <span class="text-center text-[10px] font-semibold leading-tight text-blue-100 group-hover:text-white">
                                    Upload Profile Photo<br><span class="opacity-80">(Optional)</span>
                                </span>
                                <input type="file"
                                       id="applicant_photo_input"
                                       name="APPLICANTPHOTO"
                                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                       onchange="previewUploadImage(this, 'applicant_photo_preview', 'applicant_photo_icon')"
                                       class="sr-only">
                            </label>
                        </div>

                        @if ($activeRole === 'applicant')
                            @error('APPLICANTPHOTO')
                                <p class="relative mt-2 rounded-lg bg-rose-500/20 px-3 py-1 text-xs font-semibold text-white">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>

                    {{-- Name Row --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">First Name *</label>
                            <div class="relative">
                                <i class="fa-regular fa-user pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="text"
                                       name="FNAME"
                                       value="{{ $activeRole === 'applicant' ? old('FNAME') : '' }}"
                                       required
                                       maxlength="90"
                                       placeholder="e.g. Wajio"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-brand">
                            </div>
                            @if ($activeRole === 'applicant')
                                @error('FNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Middle Name</label>
                            <div class="relative">
                                <i class="fa-regular fa-user pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="text"
                                       name="MNAME"
                                       value="{{ $activeRole === 'applicant' ? old('MNAME') : '' }}"
                                       maxlength="90"
                                       placeholder="Optional"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-brand">
                            </div>
                            @if ($activeRole === 'applicant')
                                @error('MNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Last Name *</label>
                            <div class="relative">
                                <i class="fa-regular fa-user pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="text"
                                       name="LNAME"
                                       value="{{ $activeRole === 'applicant' ? old('LNAME') : '' }}"
                                       required
                                       maxlength="90"
                                       placeholder="e.g. Tausif"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-brand">
                            </div>
                            @if ($activeRole === 'applicant')
                                @error('LNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>
                    </div>

                    {{-- Details 2-Col Grid --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Username *</label>
                            <div class="relative">
                                <i class="fa-solid fa-at pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="text"
                                       name="USERNAME"
                                       value="{{ $activeRole === 'applicant' ? old('USERNAME') : '' }}"
                                       required
                                       maxlength="90"
                                       placeholder="Choose a unique username"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-brand">
                            </div>
                            @if ($activeRole === 'applicant')
                                @error('USERNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Email Address *</label>
                            <div class="relative">
                                <i class="fa-regular fa-envelope pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="email"
                                       name="EMAILADDRESS"
                                       value="{{ $activeRole === 'applicant' ? old('EMAILADDRESS') : '' }}"
                                       required
                                       maxlength="90"
                                       placeholder="you@example.com"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-brand">
                            </div>
                            @if ($activeRole === 'applicant')
                                @error('EMAILADDRESS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Phone Number *</label>
                            <div class="relative">
                                <i class="fa-solid fa-phone pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="text"
                                       name="CONTACTNO"
                                       value="{{ $activeRole === 'applicant' ? old('CONTACTNO') : '' }}"
                                       required
                                       maxlength="90"
                                       placeholder="e.g. +880 1700-000000"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-brand">
                            </div>
                            @if ($activeRole === 'applicant')
                                @error('CONTACTNO') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Date of Birth *</label>
                            <div class="relative">
                                <i class="fa-regular fa-calendar pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="date"
                                       name="BIRTHDATE"
                                       value="{{ $activeRole === 'applicant' ? old('BIRTHDATE') : '' }}"
                                       required
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-brand">
                            </div>
                            @if ($activeRole === 'applicant')
                                @error('BIRTHDATE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Gender *</label>
                            <div class="relative">
                                <i class="fa-solid fa-venus-mars pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <select name="SEX"
                                        required
                                        class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-brand">
                                    <option value="">Select Gender</option>
                                    <option value="Male" @selected($activeRole === 'applicant' && old('SEX') === 'Male')>Male</option>
                                    <option value="Female" @selected($activeRole === 'applicant' && old('SEX') === 'Female')>Female</option>
                                    <option value="Other" @selected($activeRole === 'applicant' && old('SEX') === 'Other')>Other</option>
                                </select>
                            </div>
                            @if ($activeRole === 'applicant')
                                @error('SEX') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Civil Status *</label>
                            <div class="relative">
                                <i class="fa-solid fa-user-check pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <select name="CIVILSTATUS"
                                        required
                                        class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-brand">
                                    <option value="">Select Status</option>
                                    <option value="Single" @selected($activeRole === 'applicant' && old('CIVILSTATUS') === 'Single')>Single</option>
                                    <option value="Married" @selected($activeRole === 'applicant' && old('CIVILSTATUS') === 'Married')>Married</option>
                                    <option value="Widowed" @selected($activeRole === 'applicant' && old('CIVILSTATUS') === 'Widowed')>Widowed</option>
                                </select>
                            </div>
                            @if ($activeRole === 'applicant')
                                @error('CIVILSTATUS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Highest Qualification / Degree *</label>
                            <div class="relative">
                                <i class="fa-solid fa-graduation-cap pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="text"
                                       name="DEGREE"
                                       value="{{ $activeRole === 'applicant' ? old('DEGREE') : '' }}"
                                       required
                                       maxlength="255"
                                       placeholder="e.g. B.Sc. in CSE"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-brand">
                            </div>
                            @if ($activeRole === 'applicant')
                                @error('DEGREE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">National ID (Optional)</label>
                            <div class="relative">
                                <i class="fa-regular fa-id-card pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="text"
                                       name="NATIONALID"
                                       value="{{ $activeRole === 'applicant' ? old('NATIONALID') : '' }}"
                                       maxlength="255"
                                       placeholder="NID / Passport number"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-brand">
                            </div>
                            @if ($activeRole === 'applicant')
                                @error('NATIONALID') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>
                    </div>

                    {{-- Present Address --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Present Address *</label>
                        <div class="relative">
                            <i class="fa-solid fa-location-dot pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                            <input type="text"
                                   name="ADDRESS"
                                   value="{{ $activeRole === 'applicant' ? old('ADDRESS') : '' }}"
                                   required
                                   maxlength="255"
                                   placeholder="Street, City, District"
                                   class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-brand">
                        </div>
                        @if ($activeRole === 'applicant')
                            @error('ADDRESS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    {{-- Passwords --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Password *</label>
                            <div class="relative">
                                <i class="fa-solid fa-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="password"
                                       name="PASS"
                                       required
                                       minlength="6"
                                       placeholder="Minimum 6 characters"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-brand">
                            </div>
                            @if ($activeRole === 'applicant')
                                @error('PASS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Confirm Password *</label>
                            <div class="relative">
                                <i class="fa-solid fa-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="password"
                                       name="PASS_confirmation"
                                       required
                                       minlength="6"
                                       placeholder="Re-enter password"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-brand">
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                            class="mt-2 w-full cursor-pointer rounded-xl bg-[linear-gradient(90deg,#1d5ee6_0%,#3b5bdb_100%)] px-5 py-3 text-xs font-bold text-white shadow-[0_10px_22px_rgba(29,94,230,0.28)] transition hover:opacity-95 sm:text-sm">
                        <i class="fa-solid fa-user-plus mr-1.5"></i> Create Job Seeker Account
                    </button>
                </form>

                <div class="mt-6 border-t border-line pt-4 text-center text-xs text-muted">
                    Already have a job seeker account?
                    <a href="{{ route('login', ['role' => 'applicant']) }}" class="font-bold text-brand hover:underline">
                        Sign In Here
                    </a>
                </div>
            </div>

            {{-- PANEL 2: COMPANY (EMPLOYER) REGISTRATION --}}
            <div id="panel-reg-company" class="hidden p-6 sm:p-8">
                <form action="{{ route('company.register.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="auth_role" value="company">

                    {{-- Employer Gradient Banner with Company Logo Upload --}}
                    <div class="relative mb-6 overflow-hidden rounded-2xl bg-[linear-gradient(120deg,#4338ca_0%,#5b32d4_55%,#7c3aed_100%)] p-5 text-white shadow-[0_12px_28px_rgba(91,50,212,0.25)] sm:p-6">
                        <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10"></div>
                        <div class="pointer-events-none absolute right-16 -bottom-12 h-32 w-32 rounded-full bg-white/10"></div>

                        <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-start gap-3.5">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white text-lg text-[#5b32d4] shadow-sm">
                                    <i class="fa-solid fa-building"></i>
                                </span>
                                <div>
                                    <span class="inline-block rounded-full bg-white/20 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white">
                                        Employer Account
                                    </span>
                                    <h1 class="mt-1.5 font-head text-xl font-extrabold tracking-tight text-white">
                                        Register Your Company
                                    </h1>
                                    <p class="mt-0.5 text-xs leading-relaxed text-indigo-100">
                                        Create an employer workspace to publish vacancies and review incoming applicants.
                                    </p>
                                </div>
                            </div>

                            {{-- Company Logo Upload Trigger --}}
                            <label for="company_logo_input"
                                   class="group flex shrink-0 cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-white/55 bg-white/15 px-3.5 py-2.5 text-center text-white transition hover:border-white hover:bg-white/25 self-start sm:self-center">
                                <div class="mb-1 grid h-8 w-8 place-items-center overflow-hidden rounded-lg bg-white/15">
                                    <img id="company_logo_preview" src="" alt="Logo preview" class="hidden h-full w-full object-cover">
                                    <i id="company_logo_icon" class="fa-solid fa-arrow-up-from-bracket text-xs"></i>
                                </div>
                                <span class="text-[10px] font-semibold leading-tight text-indigo-100 group-hover:text-white">
                                    Upload Company Logo<br><span class="opacity-80">(Optional)</span>
                                </span>
                                <input type="file"
                                       id="company_logo_input"
                                       name="COMPANYLOGO"
                                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                       onchange="previewUploadImage(this, 'company_logo_preview', 'company_logo_icon')"
                                       class="sr-only">
                            </label>
                        </div>

                        @if ($activeRole === 'company')
                            @error('COMPANYLOGO')
                                <p class="relative mt-2 rounded-lg bg-rose-500/20 px-3 py-1 text-xs font-semibold text-white">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>

                    {{-- Company Name --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Name *</label>
                        <div class="relative">
                            <i class="fa-solid fa-briefcase pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                            <input type="text"
                                   name="COMPANYNAME"
                                   value="{{ $activeRole === 'company' ? old('COMPANYNAME') : '' }}"
                                   required
                                   maxlength="150"
                                   placeholder="e.g. DataDSS Ltd."
                                   class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-indigo-600">
                        </div>
                        @if ($activeRole === 'company')
                            @error('COMPANYNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    {{-- Email & Contact --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Email *</label>
                            <div class="relative">
                                <i class="fa-regular fa-envelope pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="email"
                                       name="COMPANYEMAIL"
                                       value="{{ $activeRole === 'company' ? old('COMPANYEMAIL') : '' }}"
                                       required
                                       maxlength="150"
                                       placeholder="hr@company.com"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-indigo-600">
                            </div>
                            @if ($activeRole === 'company')
                                @error('COMPANYEMAIL') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Contact No. *</label>
                            <div class="relative">
                                <i class="fa-solid fa-phone pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="text"
                                       name="COMPANYCONTACTNO"
                                       value="{{ $activeRole === 'company' ? old('COMPANYCONTACTNO') : '' }}"
                                       required
                                       maxlength="50"
                                       placeholder="+880 1800-000000"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-indigo-600">
                            </div>
                            @if ($activeRole === 'company')
                                @error('COMPANYCONTACTNO') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>
                    </div>

                    {{-- Company Location (from Admin Locations) & Company Address --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Location *</label>
                            <div class="relative">
                                <i class="fa-solid fa-location-dot pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <select name="LOCATIONID"
                                        required
                                        class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-indigo-600">
                                    <option value="">Select Location</option>
                                    @foreach ($locations as $loc)
                                        <option value="{{ $loc->LOCATIONID }}" @selected($activeRole === 'company' && (string) old('LOCATIONID') === (string) $loc->LOCATIONID)>
                                            {{ $loc->LOCATION }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @if ($activeRole === 'company')
                                @error('LOCATIONID') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Address *</label>
                            <div class="relative">
                                <i class="fa-solid fa-house pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="text"
                                       name="COMPANYADDRESS"
                                       value="{{ $activeRole === 'company' ? old('COMPANYADDRESS') : '' }}"
                                       required
                                       maxlength="255"
                                       placeholder="Office location, street, suite"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-indigo-600">
                            </div>
                            @if ($activeRole === 'company')
                                @error('COMPANYADDRESS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>
                    </div>

                    {{-- Company Mission --}}
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Mission / About (Optional)</label>
                        <div class="relative">
                            <i class="fa-solid fa-pen pointer-events-none absolute left-3.5 top-3.5 text-xs text-slate-400"></i>
                            <textarea name="COMPANYMISSION"
                                      rows="2"
                                      maxlength="1000"
                                      placeholder="Briefly describe what your company builds or does..."
                                      class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-indigo-600">{{ $activeRole === 'company' ? old('COMPANYMISSION') : '' }}</textarea>
                        </div>
                        @if ($activeRole === 'company')
                            @error('COMPANYMISSION') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    {{-- Passwords --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Password *</label>
                            <div class="relative">
                                <i class="fa-solid fa-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="password"
                                       name="COMPANYPASSWORD"
                                       required
                                       minlength="6"
                                       placeholder="Minimum 6 characters"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-indigo-600">
                            </div>
                            @if ($activeRole === 'company')
                                @error('COMPANYPASSWORD') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            @endif
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Confirm Password *</label>
                            <div class="relative">
                                <i class="fa-solid fa-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                <input type="password"
                                       name="COMPANYPASSWORD_confirmation"
                                       required
                                       minlength="6"
                                       placeholder="Re-enter password"
                                       class="w-full rounded-xl border border-[#dce4f0] bg-white py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-indigo-600">
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                            class="mt-2 w-full cursor-pointer rounded-xl bg-[linear-gradient(90deg,#4338ca_0%,#7c3aed_100%)] px-5 py-3 text-xs font-bold text-white shadow-[0_10px_22px_rgba(91,50,212,0.28)] transition hover:opacity-95 sm:text-sm">
                        <i class="fa-solid fa-building-circle-arrow-right mr-1.5"></i> Register Company Account
                    </button>
                </form>

                <div class="mt-6 border-t border-line pt-4 text-center text-xs text-muted">
                    Already registered your company?
                    <a href="{{ route('login', ['role' => 'company']) }}" class="font-bold text-indigo-600 hover:underline">
                        Company Sign In
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function switchRegisterRole(role) {
        const isApplicant = role === 'applicant';

        const appBtn = document.getElementById('reg-tab-applicant');
        const compBtn = document.getElementById('reg-tab-company');
        const appPanel = document.getElementById('panel-reg-applicant');
        const compPanel = document.getElementById('panel-reg-company');

        if (isApplicant) {
            appBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-2xl bg-[linear-gradient(90deg,#1d5ee6_0%,#3b5bdb_100%)] px-4 py-3 text-xs font-extrabold text-white shadow-sm transition sm:text-sm';
            compBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-2xl px-4 py-3 text-xs font-extrabold text-slate-600 hover:text-[#152b4b] transition sm:text-sm';
            appPanel.classList.remove('hidden');
            compPanel.classList.add('hidden');
        } else {
            compBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-2xl bg-[linear-gradient(90deg,#4338ca_0%,#7c3aed_100%)] px-4 py-3 text-xs font-extrabold text-white shadow-sm transition sm:text-sm';
            appBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-2xl px-4 py-3 text-xs font-extrabold text-slate-600 hover:text-[#152b4b] transition sm:text-sm';
            compPanel.classList.remove('hidden');
            appPanel.classList.add('hidden');
        }
    }

    function previewUploadImage(input, previewId, iconId) {
        const preview = document.getElementById(previewId);
        const icon = document.getElementById(iconId);
        const file = input.files && input.files[0];

        if (!file) {
            preview.src = '';
            preview.classList.add('hidden');
            icon.classList.remove('hidden');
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
        const card = document.getElementById('authRegisterCard');
        switchRegisterRole(card?.dataset.activeRole || 'applicant');
    });
</script>
@endsection
