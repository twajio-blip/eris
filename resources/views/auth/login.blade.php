@extends('layouts.app')

@php
    $activeRole = old('auth_role', request('role', 'applicant'));
    if (!in_array($activeRole, ['applicant', 'company'], true)) {
        $activeRole = 'applicant';
    }
@endphp

@section('title', 'Sign In — ERIS')

@section('content')
<div class="mx-auto max-w-xl px-4 py-12 sm:px-6">
    @if (session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            <i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i> {{ session('success') }}
        </div>
    @endif

    <div id="authLoginCard"
         data-active-role="{{ $activeRole }}"
         class="overflow-hidden rounded-3xl border border-[#e5ecf6] bg-white shadow-[0_18px_45px_rgba(15,34,68,0.07)]">
        {{-- Top Role Switcher Tabs --}}
        <div class="grid grid-cols-2 border-b border-line bg-slate-50/80 p-1.5">
            <button type="button"
                    id="tab-btn-applicant"
                    onclick="switchLoginRole('applicant')"
                    class="flex cursor-pointer items-center justify-center gap-2 rounded-2xl px-4 py-3 text-xs font-extrabold transition sm:text-sm">
                <i class="fa-solid fa-user-graduate"></i>
                <span>Job Seeker Sign In</span>
            </button>

            <button type="button"
                    id="tab-btn-company"
                    onclick="switchLoginRole('company')"
                    class="flex cursor-pointer items-center justify-center gap-2 rounded-2xl px-4 py-3 text-xs font-extrabold transition sm:text-sm">
                <i class="fa-solid fa-building"></i>
                <span>Company Sign In</span>
            </button>
        </div>

        {{-- PANEL 1: APPLICANT SIGN IN --}}
        <div id="panel-login-applicant" class="p-6 sm:p-8">
            <div class="mb-6 flex items-start gap-3.5 rounded-2xl border border-blue-100 bg-blue-50/70 p-4">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand text-white shadow-xs">
                    <i class="fa-solid fa-user-check"></i>
                </span>
                <div>
                    <span class="inline-block rounded-full bg-blue-100 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-brand">
                        Candidate Portal
                    </span>
                    <h1 class="mt-1 font-head text-lg font-extrabold text-[#152b4b]">Sign in as a Job Seeker</h1>
                    <p class="mt-0.5 text-xs text-slate-600">
                        Apply for open vacancies, upload your CV, and track application decisions.
                    </p>
                </div>
            </div>

            <form action="{{ route('applicant.login.attempt') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="auth_role" value="applicant">

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Applicant Username or Email *</label>
                    <input type="text"
                           name="USERNAME"
                           value="{{ $activeRole === 'applicant' ? old('USERNAME') : '' }}"
                           required
                           autofocus
                           placeholder="Enter your candidate username or email"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                    @if ($activeRole === 'applicant')
                        @error('USERNAME') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                    @endif
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Password *</label>
                    <input type="password"
                           name="PASS"
                           required
                           placeholder="Enter your password"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-brand">
                    @if ($activeRole === 'applicant')
                        @error('PASS') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                    @endif
                </div>

                <button type="submit"
                        class="w-full cursor-pointer rounded-full bg-brand px-5 py-3 text-xs font-bold text-white shadow-[0_8px_18px_#1769e828] transition hover:bg-brand-dark">
                    <i class="fa-solid fa-right-to-bracket mr-1.5"></i> Sign In to Job Seeker Account
                </button>
            </form>

            <div class="mt-6 border-t border-line pt-4 text-center text-xs text-muted">
                Don't have a job seeker account yet?
                <a href="{{ route('register', ['role' => 'applicant']) }}" class="font-bold text-brand hover:underline">
                    Create Job Seeker Account
                </a>
            </div>
        </div>

        {{-- PANEL 2: COMPANY SIGN IN --}}
        <div id="panel-login-company" class="hidden p-6 sm:p-8">
            <div class="mb-6 flex items-start gap-3.5 rounded-2xl border border-indigo-100 bg-indigo-50/70 p-4">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-indigo-600 text-white shadow-xs">
                    <i class="fa-solid fa-briefcase"></i>
                </span>
                <div>
                    <span class="inline-block rounded-full bg-indigo-100 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-indigo-700">
                        Employer Portal
                    </span>
                    <h1 class="mt-1 font-head text-lg font-extrabold text-[#152b4b]">Sign in as a Company</h1>
                    <p class="mt-0.5 text-xs text-slate-600">
                        Post job vacancies, review candidate CVs, and manage hiring decisions.
                    </p>
                </div>
            </div>

            <form action="{{ route('company.login.attempt') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="auth_role" value="company">

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Company Email *</label>
                    <input type="email"
                           name="COMPANYEMAIL"
                           value="{{ $activeRole === 'company' ? old('COMPANYEMAIL') : '' }}"
                           required
                           placeholder="hr@company.com"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-indigo-600">
                    @if ($activeRole === 'company')
                        @error('COMPANYEMAIL') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                    @endif
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold text-[#152b4b]">Password *</label>
                    <input type="password"
                           name="COMPANYPASSWORD"
                           required
                           placeholder="Enter your employer password"
                           class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none focus:border-indigo-600">
                    @if ($activeRole === 'company')
                        @error('COMPANYPASSWORD') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                    @endif
                </div>

                <button type="submit"
                        class="w-full cursor-pointer rounded-full bg-indigo-600 px-5 py-3 text-xs font-bold text-white shadow-[0_8px_18px_rgba(79,70,229,0.25)] transition hover:bg-indigo-700">
                    <i class="fa-solid fa-building-lock mr-1.5"></i> Sign In to Employer Dashboard
                </button>
            </form>

            <div class="mt-6 border-t border-line pt-4 text-center text-xs text-muted">
                Want to hire on ERIS?
                <a href="{{ route('register', ['role' => 'company']) }}" class="font-bold text-indigo-600 hover:underline">
                    Register Your Company
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function switchLoginRole(role) {
        const isApplicant = role === 'applicant';

        const appBtn = document.getElementById('tab-btn-applicant');
        const compBtn = document.getElementById('tab-btn-company');
        const appPanel = document.getElementById('panel-login-applicant');
        const compPanel = document.getElementById('panel-login-company');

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
        const card = document.getElementById('authLoginCard');
        switchLoginRole(card?.dataset.activeRole || 'applicant');
    });
</script>
@endsection