@extends('layouts.app')

@php
    $activeRole = old('auth_role', request('role', 'applicant'));
    if (!in_array($activeRole, ['applicant', 'company'], true)) {
        $activeRole = 'applicant';
    }
@endphp

@section('title', 'Create Account — ERIS')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
    <div id="authRegisterCard"
         data-active-role="{{ $activeRole }}"
         class="overflow-hidden rounded-3xl border border-[#e5ecf6] bg-white shadow-[0_18px_45px_rgba(15,34,68,0.07)]">
        {{-- Top Role Switcher Tabs --}}
        <div class="grid grid-cols-2 border-b border-line bg-slate-50/80 p-1.5">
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
            <div class="mb-6 flex items-start gap-3.5 rounded-2xl border border-blue-100 bg-blue-50/70 p-4">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand text-white shadow-xs">
                    <i class="fa-solid fa-id-card-clip"></i>
                </span>
                <div>
                    <span class="inline-block rounded-full bg-blue-100 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-brand">
                        Candidate Account
                    </span>
                    <h1 class="mt-1 font-head text-lg font-extrabold text-[#152b4b]">Register as a Job Seeker</h1>
                    <p class="mt-0.5 text-xs text-slate-600">
                        Build your candidate profile once and apply to verified employers across ERIS.
                    </p>
                </div>
            </div>

            <form action="{{ route('applicant.register.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="auth_role" value="applicant">

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">First Name *</label>
                        <input type="text"
                               name="FNAME"
                               value="{{ $activeRole === 'applicant' ? old('FNAME') : '' }}"
                               required
                               maxlength="90"
                               placeholder="e.g. Wajio"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                        @if ($activeRole === 'applicant')
                            @error('FNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Middle Name</label>
                        <input type="text"
                               name="MNAME"
                               value="{{ $activeRole === 'applicant' ? old('MNAME') : '' }}"
                               maxlength="90"
                               placeholder="Optional"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                        @if ($activeRole === 'applicant')
                            @error('MNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Last Name *</label>
                        <input type="text"
                               name="LNAME"
                               value="{{ $activeRole === 'applicant' ? old('LNAME') : '' }}"
                               required
                               maxlength="90"
                               placeholder="e.g. Tausif"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                        @if ($activeRole === 'applicant')
                            @error('LNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Username *</label>
                        <input type="text"
                               name="USERNAME"
                               value="{{ $activeRole === 'applicant' ? old('USERNAME') : '' }}"
                               required
                               maxlength="90"
                               placeholder="Choose a unique username"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                        @if ($activeRole === 'applicant')
                            @error('USERNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Email Address *</label>
                        <input type="email"
                               name="EMAILADDRESS"
                               value="{{ $activeRole === 'applicant' ? old('EMAILADDRESS') : '' }}"
                               required
                               maxlength="90"
                               placeholder="you@example.com"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                        @if ($activeRole === 'applicant')
                            @error('EMAILADDRESS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Phone Number *</label>
                        <input type="text"
                               name="CONTACTNO"
                               value="{{ $activeRole === 'applicant' ? old('CONTACTNO') : '' }}"
                               required
                               maxlength="90"
                               placeholder="e.g. +880 1700-000000"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                        @if ($activeRole === 'applicant')
                            @error('CONTACTNO') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Date of Birth *</label>
                        <input type="date"
                               name="BIRTHDATE"
                               value="{{ $activeRole === 'applicant' ? old('BIRTHDATE') : '' }}"
                               required
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                        @if ($activeRole === 'applicant')
                            @error('BIRTHDATE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Gender *</label>
                        <select name="SEX"
                                required
                                class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                            <option value="">Select Gender</option>
                            <option value="Male" @selected($activeRole === 'applicant' && old('SEX') === 'Male')>Male</option>
                            <option value="Female" @selected($activeRole === 'applicant' && old('SEX') === 'Female')>Female</option>
                            <option value="Other" @selected($activeRole === 'applicant' && old('SEX') === 'Other')>Other</option>
                        </select>
                        @if ($activeRole === 'applicant')
                            @error('SEX') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Civil Status *</label>
                        <select name="CIVILSTATUS"
                                required
                                class="w-full rounded-xl border border-[#dce4f0] bg-white px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                            <option value="">Select Status</option>
                            <option value="Single" @selected($activeRole === 'applicant' && old('CIVILSTATUS') === 'Single')>Single</option>
                            <option value="Married" @selected($activeRole === 'applicant' && old('CIVILSTATUS') === 'Married')>Married</option>
                            <option value="Widowed" @selected($activeRole === 'applicant' && old('CIVILSTATUS') === 'Widowed')>Widowed</option>
                        </select>
                        @if ($activeRole === 'applicant')
                            @error('CIVILSTATUS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Highest Qualification / Degree *</label>
                        <input type="text"
                               name="DEGREE"
                               value="{{ $activeRole === 'applicant' ? old('DEGREE') : '' }}"
                               required
                               maxlength="255"
                               placeholder="e.g. B.Sc. in CSE"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                        @if ($activeRole === 'applicant')
                            @error('DEGREE') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">National ID (Optional)</label>
                        <input type="text"
                               name="NATIONALID"
                               value="{{ $activeRole === 'applicant' ? old('NATIONALID') : '' }}"
                               maxlength="255"
                               placeholder="NID / Passport number"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                        @if ($activeRole === 'applicant')
                            @error('NATIONALID') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Present Address *</label>
                    <input type="text"
                           name="ADDRESS"
                           value="{{ $activeRole === 'applicant' ? old('ADDRESS') : '' }}"
                           required
                           maxlength="255"
                           placeholder="Street, City, District"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                    @if ($activeRole === 'applicant')
                        @error('ADDRESS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Password *</label>
                        <input type="password"
                               name="PASS"
                               required
                               minlength="6"
                               placeholder="Minimum 6 characters"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                        @if ($activeRole === 'applicant')
                            @error('PASS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Confirm Password *</label>
                        <input type="password"
                               name="PASS_confirmation"
                               required
                               minlength="6"
                               placeholder="Re-enter password"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                    </div>
                </div>

                <button type="submit"
                        class="w-full cursor-pointer rounded-full bg-brand px-5 py-3 text-xs font-bold text-white shadow-[0_8px_18px_#1769e828] transition hover:bg-brand-dark">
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
            <div class="mb-6 flex items-start gap-3.5 rounded-2xl border border-indigo-100 bg-indigo-50/70 p-4">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-indigo-600 text-white shadow-xs">
                    <i class="fa-solid fa-building-circle-check"></i>
                </span>
                <div>
                    <span class="inline-block rounded-full bg-indigo-100 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-indigo-700">
                        Employer Account
                    </span>
                    <h1 class="mt-1 font-head text-lg font-extrabold text-[#152b4b]">Register Your Company</h1>
                    <p class="mt-0.5 text-xs text-slate-600">
                        Create an employer workspace to publish vacancies and review incoming applicants.
                    </p>
                </div>
            </div>

            <form action="{{ route('company.register.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="auth_role" value="company">

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Name *</label>
                    <input type="text"
                           name="COMPANYNAME"
                           value="{{ $activeRole === 'company' ? old('COMPANYNAME') : '' }}"
                           required
                           maxlength="150"
                           placeholder="e.g. DataDSS Ltd."
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-indigo-600">
                    @if ($activeRole === 'company')
                        @error('COMPANYNAME') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Email *</label>
                        <input type="email"
                               name="COMPANYEMAIL"
                               value="{{ $activeRole === 'company' ? old('COMPANYEMAIL') : '' }}"
                               required
                               maxlength="150"
                               placeholder="hr@company.com"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-indigo-600">
                        @if ($activeRole === 'company')
                            @error('COMPANYEMAIL') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Contact No. *</label>
                        <input type="text"
                               name="COMPANYCONTACTNO"
                               value="{{ $activeRole === 'company' ? old('COMPANYCONTACTNO') : '' }}"
                               required
                               maxlength="50"
                               placeholder="e.g. +880 1800-000000"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-indigo-600">
                        @if ($activeRole === 'company')
                            @error('COMPANYCONTACTNO') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Address *</label>
                    <input type="text"
                           name="COMPANYADDRESS"
                           value="{{ $activeRole === 'company' ? old('COMPANYADDRESS') : '' }}"
                           required
                           maxlength="255"
                           placeholder="Office location, City"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-indigo-600">
                    @if ($activeRole === 'company')
                        @error('COMPANYADDRESS') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    @endif
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Mission / About (Optional)</label>
                    <textarea name="COMPANYMISSION"
                              rows="2"
                              maxlength="1000"
                              placeholder="Briefly describe what your company builds or does..."
                              class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-indigo-600">{{ $activeRole === 'company' ? old('COMPANYMISSION') : '' }}</textarea>
                    @if ($activeRole === 'company')
                        @error('COMPANYMISSION') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Password *</label>
                        <input type="password"
                               name="COMPANYPASSWORD"
                               required
                               minlength="6"
                               placeholder="Minimum 6 characters"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-indigo-600">
                        @if ($activeRole === 'company')
                            @error('COMPANYPASSWORD') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Confirm Password *</label>
                        <input type="password"
                               name="COMPANYPASSWORD_confirmation"
                               required
                               minlength="6"
                               placeholder="Re-enter password"
                               class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-indigo-600">
                    </div>
                </div>

                <button type="submit"
                        class="w-full cursor-pointer rounded-full bg-indigo-600 px-5 py-3 text-xs font-bold text-white shadow-[0_8px_18px_rgba(79,70,229,0.25)] transition hover:bg-indigo-700">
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

        if (isApplicant) {
            appBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-2xl bg-brand px-4 py-3 text-xs font-extrabold text-white shadow-sm transition sm:text-sm';
            compBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-2xl px-4 py-3 text-xs font-extrabold text-slate-600 hover:text-[#152b4b] transition sm:text-sm';
            appPanel.classList.remove('hidden');
            compPanel.classList.add('hidden');
        } else {
            compBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-2xl bg-indigo-600 px-4 py-3 text-xs font-extrabold text-white shadow-sm transition sm:text-sm';
            appBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-2xl px-4 py-3 text-xs font-extrabold text-slate-600 hover:text-[#152b4b] transition sm:text-sm';
            compPanel.classList.remove('hidden');
            appPanel.classList.add('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const card = document.getElementById('authRegisterCard');
        switchRegisterRole(card?.dataset.activeRole || 'applicant');
    });
</script>
@endsection