@extends('layouts.auth')

@php
    $activeRole = old('auth_role', request('role', 'applicant'));
    if (!in_array($activeRole, ['applicant', 'company'], true)) {
        $activeRole = 'applicant';
    }
@endphp

@section('title', 'Create Account — ERIS')
@section('auth_hero_title')
    Land on the right role with <span class="text-[#5ee0ff]">ERIS</span>
@endsection
@section('auth_hero_subtitle', 'Create your Applicant or Company account in minutes and connect directly with verified opportunities.')

@section('content')
<div class="mx-auto w-full max-w-2xl">
    <div id="authRegisterCard"
         data-active-role="{{ $activeRole }}"
         class="w-full py-2">

            {{-- Top Role Switcher Tabs --}}
            <div class="mb-4 grid grid-cols-2 gap-1.5 rounded-2xl border border-[#dce4f0] bg-white/75 p-1.5">
                <button type="button"
                        id="reg-tab-applicant"
                        onclick="switchRegisterRole('applicant')"
                        class="flex cursor-pointer items-center justify-center gap-2 rounded-2xl px-4 py-2.5 text-xs font-extrabold transition sm:text-sm">
                    <i class="fa-solid fa-user-graduate"></i>
                    <span>Create Applicant Account</span>
                </button>

                <button type="button"
                        id="reg-tab-company"
                        onclick="switchRegisterRole('company')"
                        class="flex cursor-pointer items-center justify-center gap-2 rounded-2xl px-4 py-2.5 text-xs font-extrabold transition sm:text-sm">
                    <i class="fa-solid fa-building"></i>
                    <span>Register a Company</span>
                </button>
            </div>

            <div>
                @include('auth.partials.social-buttons', ['actionLabel' => 'Create account'])
            </div>

            {{-- PANEL 1: JOB SEEKER (APPLICANT) REGISTRATION --}}
            <div id="panel-reg-applicant" class="pb-4">
                <form action="{{ route('applicant.register.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="hidden" name="auth_role" value="applicant">

                    <div class="mb-2">
                        <h1 class="font-head text-xl font-extrabold tracking-tight text-navy">
                            Create Applicant Account
                        </h1>
                        <p class="mt-0.5 text-xs text-muted">
                            Sign up in seconds — you can complete your full profile &amp; CV from your dashboard.
                        </p>
                    </div>

                    {{-- Username --}}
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

                    {{-- Email & Phone --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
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
                        <i class="fa-solid fa-user-plus mr-1.5"></i> Create Applicant Account
                    </button>
                </form>

                <div class="mt-6 border-t border-line pt-4 text-center text-xs text-muted">
                    Already have an applicant account?
                    <a href="{{ route('login', ['role' => 'applicant']) }}" class="font-bold text-brand hover:underline">
                        Sign In Here
                    </a>
                </div>
            </div>

            {{-- PANEL 2: COMPANY (EMPLOYER) REGISTRATION --}}
            <div id="panel-reg-company" class="hidden pb-4">
                <form action="{{ route('company.register.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <input type="hidden" name="auth_role" value="company">

                    {{-- Compact Employer Banner with Company Logo Upload --}}
                    <div class="relative mb-3 overflow-hidden rounded-2xl bg-[linear-gradient(120deg,#4338ca_0%,#5b32d4_55%,#7c3aed_100%)] p-3.5 text-white shadow-[0_10px_24px_rgba(91,50,212,0.22)]">
                        <div class="relative flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-3">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white text-sm text-[#5b32d4] shadow-sm">
                                    <i class="fa-solid fa-building"></i>
                                </span>
                                <div>
                                    <h1 class="font-head text-base font-extrabold tracking-tight text-white">
                                        Register Your Company
                                    </h1>
                                    <p class="text-[11px] text-indigo-100">
                                        Create an employer workspace to publish vacancies.
                                    </p>
                                </div>
                            </div>

                            {{-- Company Logo Upload Trigger --}}
                            <label for="company_logo_input"
                                   class="group flex shrink-0 cursor-pointer items-center gap-2 rounded-xl border border-dashed border-white/55 bg-white/15 px-3 py-1.5 text-white transition hover:border-white hover:bg-white/25 self-start sm:self-center">
                                <div class="grid h-7 w-7 place-items-center overflow-hidden rounded-lg bg-white/15">
                                    <img id="company_logo_preview" src="" alt="Logo preview" class="hidden h-full w-full object-cover">
                                    <i id="company_logo_icon" class="fa-solid fa-arrow-up-from-bracket text-[11px]"></i>
                                </div>
                                <span class="text-[10px] font-semibold leading-tight text-indigo-100 group-hover:text-white">
                                    Upload Logo (Optional)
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

<script>
    function switchRegisterRole(role) {
        const isApplicant = role === 'applicant';

        const appBtn = document.getElementById('reg-tab-applicant');
        const compBtn = document.getElementById('reg-tab-company');
        const appPanel = document.getElementById('panel-reg-applicant');
        const compPanel = document.getElementById('panel-reg-company');
        const companyBg = document.getElementById('authBrandBgCompany');

        if (isApplicant) {
            appBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-2xl bg-[linear-gradient(90deg,#1d5ee6_0%,#3b5bdb_100%)] px-4 py-2.5 text-xs font-extrabold text-white shadow-sm transition sm:text-sm';
            compBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-2xl px-4 py-2.5 text-xs font-extrabold text-slate-600 hover:text-[#152b4b] transition sm:text-sm';
            appPanel.classList.remove('hidden');
            compPanel.classList.add('hidden');
            companyBg?.classList.add('opacity-0');
        } else {
            compBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-2xl bg-[linear-gradient(90deg,#4338ca_0%,#7c3aed_100%)] px-4 py-2.5 text-xs font-extrabold text-white shadow-sm transition sm:text-sm';
            appBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-2xl px-4 py-2.5 text-xs font-extrabold text-slate-600 hover:text-[#152b4b] transition sm:text-sm';
            compPanel.classList.remove('hidden');
            appPanel.classList.add('hidden');
            companyBg?.classList.remove('opacity-0');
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
