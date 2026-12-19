@extends('layouts.app')

@section('title', 'Admin Sign In — ERIS')

@section('content')
<div class="mx-auto max-w-md px-4 pt-28 pb-14 sm:px-6 md:pt-32">
    <div class="rounded-2xl border border-[#e9eef6] bg-white p-7 shadow-[0_12px_32px_rgba(19,43,80,0.06)]">
        <div class="mb-6 text-center">
            <span class="mx-auto mb-3 grid h-12 w-12 place-items-center rounded-2xl bg-[linear-gradient(135deg,#267df3,#0753c9)] text-lg text-white shadow-[0_8px_18px_#1769e833]">
                <i class="fa-solid fa-user-shield"></i>
            </span>
            <h1 class="font-head text-xl font-extrabold tracking-[-0.5px] text-[#152b4b]">
                Admin Control Panel
            </h1>
            <p class="mt-1 text-xs text-muted">
                Sign in with your administrator credentials
            </p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-semibold text-emerald-800">
                <i class="fa-solid fa-circle-check mr-1.5 text-emerald-600"></i> {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-semibold text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.attempt') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="USERNAME" class="mb-1.5 block text-xs font-bold text-[#152b4b]">Username</label>
                <input type="text"
                       id="USERNAME"
                       name="USERNAME"
                       value="{{ old('USERNAME') }}"
                       required
                       autofocus
                       placeholder="Enter admin username"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none transition focus:border-brand">
            </div>

            <div>
                <label for="PASS" class="mb-1.5 block text-xs font-bold text-[#152b4b]">Password</label>
                <input type="password"
                       id="PASS"
                       name="PASS"
                       required
                       placeholder="••••••••"
                       class="w-full rounded-xl border border-[#dce4f0] px-3.5 py-2.5 text-sm text-ink outline-none transition focus:border-brand">
            </div>

            <button type="submit"
                    class="w-full cursor-pointer rounded-xl bg-brand py-2.5 text-xs font-bold text-white shadow-[0_8px_18px_#1769e82e] transition hover:bg-brand-dark">
                <i class="fa-solid fa-right-to-bracket mr-1.5"></i> Sign In
            </button>
        </form>
    </div>
</div>
@endsection