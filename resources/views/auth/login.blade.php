@extends('layouts.app')

@php
    $activeRole = old('auth_role', request('role', 'applicant'));
    if (!in_array($activeRole, ['applicant', 'company'], true)) {
        $activeRole = 'applicant';
    }
@endphp

@section('title', 'Sign In — ERIS')

@section('content')
<div class="relative flex min-h-[calc(100vh-140px)] items-center justify-center overflow-hidden bg-[#f8faff] bg-[linear-gradient(to_right,rgba(23,105,232,0.035)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.035)_1px,transparent_1px)] bg-[size:40px_40px] px-4 py-12 sm:px-6">
    <div class="pointer-events-none absolute -left-24 top-10 h-64 w-64 rounded-full bg-[#dbeafe]/60 blur-2xl"></div>
    <div class="pointer-events-none absolute -right-24 bottom-10 h-64 w-64 rounded-full bg-[#e0e7ff]/60 blur-2xl"></div>

    <div class="relative w-full max-w-md">
        @if (session('success'))
            <div class="mb-4 flex items-center gap-2.5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-xs">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div id="authLoginCard"
             data-active-role="{{ $activeRole }}"
             class="overflow-hidden rounded-3xl border border-[#e4ebf5] bg-white p-6 shadow-[0_20px_50px_rgba(17,43,81,0.07)] sm:p-8">

            {{-- Compact Segmented Role Switcher --}}
            <div class="mb-6 grid grid-cols-2 rounded-2xl bg-[#f1f5fb] p-1">
                <button type="button"
                        id="tab-btn-applicant"
                        onclick="switchLoginRole('applicant')"
                        class="flex cursor-pointer items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold transition">
                    <i class="fa-solid fa-user-graduate"></i>
                    <span>Job Seeker</span>
                </button>

                <button type="button"
                        id="tab-btn-company"
                        onclick="switchLoginRole('company')"
                        class="flex cursor-pointer items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold transition">
                    <i class="fa-solid fa-building"></i>
                    <span>Company</span>
                </button>
            </div>

            {{-- PANEL 1: APPLICANT SIGN IN --}}
            <div id="panel-login-applicant">
                <div class="mb-6 text-center">
                    <div class="mx-auto mb-3 grid h-11 w-11 place-items-center rounded-2xl bg-brand-soft text-base text-brand ring-1 ring-brand/15">
                        <i class="fa-solid fa-right-to-bracket"></i>
                    </div>
                    <h1 class="font-head text-2xl font-extrabold tracking-tight text-navy">
                        Welcome back
                    </h1>
                    <p class="mt-1 text-xs text-muted">
                        Sign in to your <span class="font-semibold text-brand">Job Seeker</span> account to apply and track CVs.
                    </p>
                </div>

                <form action="{{ route('applicant.login.attempt') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="auth_role" value="applicant">

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-navy">Username or Email</label>
                        <div class="relative">
                            <i class="fa-regular fa-user pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                            <input type="text"
                                   id="applicant_username_input"
                                   name="USERNAME"
                                   value="{{ $activeRole === 'applicant' ? old('USERNAME') : '' }}"
                                   required
                                   @if ($activeRole === 'applicant') autofocus @endif
                                   placeholder="you@example.com or username"
                                   class="w-full rounded-xl border border-[#dce4f0] bg-[#fbfdff] py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-brand focus:bg-white focus:ring-3 focus:ring-brand/10">
                        </div>
                        @if ($activeRole === 'applicant')
                            @error('USERNAME') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-navy">Password</label>
                        <div class="relative">
                            <i class="fa-solid fa-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                            <input type="password"
                                   id="applicant_password_input"
                                   name="PASS"
                                   required
                                   placeholder="Enter your password"
                                   class="w-full rounded-xl border border-[#dce4f0] bg-[#fbfdff] py-2.5 pl-9 pr-10 text-sm text-ink outline-none transition focus:border-brand focus:bg-white focus:ring-3 focus:ring-brand/10">
                            <button type="button"
                                    onclick="togglePasswordVisibility('applicant_password_input', this)"
                                    aria-label="Toggle password visibility"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-xs text-slate-400 transition hover:text-ink">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        @if ($activeRole === 'applicant')
                            @error('PASS') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <button type="submit"
                            class="mt-1 w-full cursor-pointer rounded-xl bg-brand px-5 py-2.5 text-sm font-bold text-white shadow-[0_8px_18px_rgba(23,105,232,0.24)] transition hover:bg-brand-dark">
                        Sign In as Job Seeker
                    </button>
                </form>

                <div class="mt-6 border-t border-line pt-4 text-center text-xs text-muted">
                    New to ERIS?
                    <a href="{{ route('register', ['role' => 'applicant']) }}" class="font-bold text-brand hover:underline">
                        Create Job Seeker Account
                    </a>
                </div>
            </div>

            {{-- PANEL 2: COMPANY SIGN IN --}}
            <div id="panel-login-company" class="hidden">
                <div class="mb-6 text-center">
                    <div class="mx-auto mb-3 grid h-11 w-11 place-items-center rounded-2xl bg-indigo-50 text-base text-indigo-600 ring-1 ring-indigo-200">
                        <i class="fa-solid fa-building"></i>
                    </div>
                    <h1 class="font-head text-2xl font-extrabold tracking-tight text-navy">
                        Company Sign In
                    </h1>
                    <p class="mt-1 text-xs text-muted">
                        Access your <span class="font-semibold text-indigo-600">Company</span> workspace to post jobs and review applicants.
                    </p>
                </div>

                <form action="{{ route('company.login.attempt') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="auth_role" value="company">

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-navy">Company Email</label>
                        <div class="relative">
                            <i class="fa-regular fa-envelope pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                            <input type="email"
                                   id="company_email_input"
                                   name="COMPANYEMAIL"
                                   value="{{ $activeRole === 'company' ? old('COMPANYEMAIL') : '' }}"
                                   required
                                   @if ($activeRole === 'company') autofocus @endif
                                   placeholder="hr@company.com"
                                   class="w-full rounded-xl border border-[#dce4f0] bg-[#fbfdff] py-2.5 pl-9 pr-3.5 text-sm text-ink outline-none transition focus:border-indigo-600 focus:bg-white focus:ring-3 focus:ring-indigo-600/10">
                        </div>
                        @if ($activeRole === 'company')
                            @error('COMPANYEMAIL') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-navy">Password</label>
                        <div class="relative">
                            <i class="fa-solid fa-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                            <input type="password"
                                   id="company_password_input"
                                   name="COMPANYPASSWORD"
                                   required
                                   placeholder="Enter your company password"
                                   class="w-full rounded-xl border border-[#dce4f0] bg-[#fbfdff] py-2.5 pl-9 pr-10 text-sm text-ink outline-none transition focus:border-indigo-600 focus:bg-white focus:ring-3 focus:ring-indigo-600/10">
                            <button type="button"
                                    onclick="togglePasswordVisibility('company_password_input', this)"
                                    aria-label="Toggle password visibility"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-xs text-slate-400 transition hover:text-ink">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        @if ($activeRole === 'company')
                            @error('COMPANYPASSWORD') <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror
                        @endif
                    </div>

                    <button type="submit"
                            class="mt-1 w-full cursor-pointer rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white shadow-[0_8px_18px_rgba(79,70,229,0.24)] transition hover:bg-indigo-700">
                        Sign In as Company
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
</div>

<script>
    function switchLoginRole(role) {
        const isApplicant = role === 'applicant';

        const appBtn = document.getElementById('tab-btn-applicant');
        const compBtn = document.getElementById('tab-btn-company');
        const appPanel = document.getElementById('panel-login-applicant');
        const compPanel = document.getElementById('panel-login-company');

        if (isApplicant) {
            appBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-white px-3 py-2.5 text-xs font-extrabold text-brand shadow-xs transition';
            compBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold text-slate-500 hover:text-navy transition';
            appPanel.classList.remove('hidden');
            compPanel.classList.add('hidden');
        } else {
            compBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-xl bg-white px-3 py-2.5 text-xs font-extrabold text-indigo-600 shadow-xs transition';
            appBtn.className = 'flex cursor-pointer items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold text-slate-500 hover:text-navy transition';
            compPanel.classList.remove('hidden');
            appPanel.classList.add('hidden');
        }
    }

    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (!input || !icon) {
            return;
        }

        const showing = input.type === 'text';
        input.type = showing ? 'password' : 'text';
        icon.className = showing ? 'fa-regular fa-eye' : 'fa-regular fa-eye-slash';
    }

    document.addEventListener('DOMContentLoaded', function () {
        const card = document.getElementById('authLoginCard');
        switchLoginRole(card?.dataset.activeRole || 'applicant');
    });
</script>
@endsection
