@php
    $isHome = request()->routeIs('home');
    $isApplicantDashboard = request()->routeIs('applicant.*');
@endphp

@if ($isApplicantDashboard)
    {{-- Clean White Workspace Header for Applicant Dashboard --}}
    <header class="sticky top-0 z-50 border-b border-[#e5ecf6] bg-white/95 backdrop-blur-md">
        <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-linear-to-br from-[#267df3] to-[#0753c9] text-base text-white shadow-md shadow-brand/20">
                    <i class="fa-solid fa-bolt"></i>
                </span>
                <span class="font-head text-[20px] font-extrabold leading-none tracking-tight text-[#152b4b]">
                    eris<span class="text-brand">jobs</span>
                    <small class="mt-0.5 block font-sans text-[7px] font-bold tracking-[1.5px] text-[#7b8aa2]">
                        CANDIDATE WORKSPACE
                    </small>
                </span>
            </a>

            <div class="flex items-center gap-3 sm:gap-5">
                <a href="{{ route('applicant.dashboard') }}" class="text-[13px] font-semibold transition {{ request()->routeIs('applicant.dashboard') ? 'text-brand' : 'text-[#52627a] hover:text-brand' }}">
                    <i class="fa-solid fa-gauge mr-1 text-brand/80"></i> Dashboard
                </a>
                <a href="{{ route('applicant.cv.index') }}" class="text-[13px] font-semibold transition {{ request()->routeIs('applicant.cv.*') ? 'text-brand' : 'text-[#52627a] hover:text-brand' }}">
                    <i class="fa-regular fa-file-lines mr-1 text-brand/80"></i> My CV
                </a>
                <a href="{{ route('jobs.index') }}" class="hidden text-[13px] font-semibold text-[#52627a] transition hover:text-brand sm:inline-block">
                    <i class="fa-solid fa-briefcase mr-1 text-brand/80"></i> Browse Jobs
                </a>

                @if (session()->has('applicant_id'))
                    <span class="hidden items-center gap-1.5 rounded-full bg-brand-soft px-3 py-1 text-[12px] font-bold text-brand md:inline-flex">
                        <i class="fa-solid fa-user-graduate"></i>
                        {{ session('applicant_name') }}
                    </span>
                    <form action="{{ route('applicant.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="cursor-pointer rounded-full border border-rose-200 bg-rose-50 px-3.5 py-1.5 text-[12px] font-bold text-rose-600 transition hover:bg-rose-100">
                            <i class="fa-solid fa-right-from-bracket mr-1"></i> Sign Out
                        </button>
                    </form>
                @endif
            </div>
        </nav>
    </header>
@else
<header class="{{ $isHome ? 'fixed top-4 inset-x-0' : 'sticky top-3 mt-3' }} z-50 px-3 sm:px-6">
    <nav class="mx-auto max-w-7xl rounded-full border border-white/20 bg-[#0e1f3d]/75 px-4 py-2.5 shadow-[0_14px_40px_rgba(6,16,38,0.28)] backdrop-blur-xl sm:px-6">
        <div class="flex items-center justify-between gap-4">
            {{-- Brand Logo --}}
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-linear-to-br from-[#267df3] to-[#0753c9] text-base text-white shadow-md shadow-brand/25">
                    <i class="fa-solid fa-bolt"></i>
                </span>
                <span class="font-head text-[20px] font-extrabold leading-none tracking-tight text-white">
                    eris<span class="text-[#5ee0ff]">jobs</span>
                    <small class="mt-0.5 block font-sans text-[7px] font-bold tracking-[1.5px] text-slate-300">
                        CV ADVERTISING
                    </small>
                </span>
            </a>

            {{-- Desktop Menu (xl and up) --}}
            <ul class="hidden items-center gap-5 xl:flex">
                <li>
                    <a href="{{ route('home') }}"
                       class="py-2 text-[13px] font-semibold transition hover:text-[#5ee0ff] {{ request()->routeIs('home') ? 'text-[#5ee0ff]' : 'text-slate-200' }}">
                        Home
                    </a>
                </li>

                {{-- Job Search Hover Dropdown --}}
                <li class="group relative py-2">
                    <button type="button" class="flex items-center gap-1.5 text-[13px] font-semibold text-slate-200 transition group-hover:text-[#5ee0ff]">
                        Job Search
                        <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-200 group-hover:rotate-180"></i>
                    </button>
                    <ul class="invisible absolute left-0 top-full z-50 mt-2 w-56 translate-y-2 rounded-2xl border border-line bg-white p-2 opacity-0 shadow-xl shadow-slate-900/15 transition-all duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
                        <li>
                            <a href="{{ route('jobs.search', ['mode' => 'advance']) }}"
                               class="block rounded-xl px-3.5 py-2.5 text-[13px] font-medium text-ink transition hover:bg-brand-soft hover:text-brand">
                                Advance Search
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('jobs.search', ['mode' => 'company']) }}"
                               class="block rounded-xl px-3.5 py-2.5 text-[13px] font-medium text-ink transition hover:bg-brand-soft hover:text-brand">
                                Job By Company
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('jobs.search', ['mode' => 'function']) }}"
                               class="block rounded-xl px-3.5 py-2.5 text-[13px] font-medium text-ink transition hover:bg-brand-soft hover:text-brand">
                                Job By Function
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('jobs.search', ['mode' => 'title']) }}"
                               class="block rounded-xl px-3.5 py-2.5 text-[13px] font-medium text-ink transition hover:bg-brand-soft hover:text-brand">
                                Job By Title
                            </a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="{{ route('events.index') }}"
                       class="py-2 text-[13px] font-semibold transition hover:text-[#5ee0ff] {{ request()->routeIs('events.*') ? 'text-[#5ee0ff]' : 'text-slate-200' }}">
                        Events
                    </a>
                </li>

                <li>
                    <a href="{{ route('companies.index') }}"
                       class="py-2 text-[13px] font-semibold transition hover:text-[#5ee0ff] {{ request()->routeIs('companies.*') ? 'text-[#5ee0ff]' : 'text-slate-200' }}">
                        Company
                    </a>
                </li>
                <li>
                    <a href="{{ route('jobs.index') }}"
                       class="py-2 text-[13px] font-semibold transition hover:text-[#5ee0ff] {{ request()->routeIs('jobs.*') ? 'text-[#5ee0ff]' : 'text-slate-200' }}">
                        Hiring Now
                    </a>
                </li>
                <li>
                    <a href="{{ route('about') }}"
                       class="py-2 text-[13px] font-semibold transition hover:text-[#5ee0ff] {{ request()->routeIs('about') ? 'text-[#5ee0ff]' : 'text-slate-200' }}">
                        About Us
                    </a>
                </li>
                <li>
                    <a href="{{ route('contact') }}"
                       class="py-2 text-[13px] font-semibold transition hover:text-[#5ee0ff] {{ request()->routeIs('contact') ? 'text-[#5ee0ff]' : 'text-slate-200' }}">
                        Contact
                    </a>
                </li>
            </ul>

            {{-- Right Utility & Auth Actions --}}
            <div class="hidden shrink-0 items-center gap-4 lg:flex">
                <span class="hidden items-center gap-1.5 text-[12px] font-medium text-slate-300 2xl:inline-flex">
                    <i class="fa-solid fa-phone text-[#5ee0ff]"></i> 01911403919
                </span>

                @if (session()->has('applicant_id'))
                    <span class="inline-flex items-center gap-1.5 text-[12px] font-semibold text-white">
                        <i class="fa-solid fa-user-graduate text-[#5ee0ff]"></i>
                        {{ session('applicant_name') }}
                    </span>
                    <a href="{{ route('applicant.dashboard') }}" class="rounded-full bg-white/15 px-3.5 py-1.5 text-[12px] font-semibold text-white transition hover:bg-white/25">
                        <i class="fa-solid fa-folder-open mr-1"></i> My Applications
                    </a>
                    <form action="{{ route('applicant.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="cursor-pointer text-[12px] font-semibold text-rose-300 transition hover:text-rose-200">
                            Sign Out
                        </button>
                    </form>
                @elseif (session()->has('company_id'))
                    <span class="inline-flex items-center gap-1.5 text-[12px] font-semibold text-white">
                        <i class="fa-solid fa-building text-[#5ee0ff]"></i>
                        {{ session('company_name') }}
                    </span>
                    <a href="{{ route('admin.dashboard') }}" class="rounded-full bg-brand px-4 py-1.5 text-[12px] font-semibold text-white shadow-md shadow-brand/30 transition hover:bg-brand-dark">
                        <i class="fa-solid fa-gauge-high mr-1"></i> Employer Panel
                    </a>
                    <form action="{{ route('company.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="cursor-pointer text-[12px] font-semibold text-rose-300 transition hover:text-rose-200">
                            Sign Out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-[13px] font-semibold text-slate-200 transition hover:text-white">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 rounded-full bg-brand px-4 py-2 text-[12px] font-bold text-white shadow-md shadow-brand/30 transition hover:bg-brand-dark">
                        <i class="fa-solid fa-user-plus"></i> Create Account
                    </a>
                @endif
            </div>

            {{-- Mobile Hamburger Button --}}
            <button type="button"
                    id="mobileMenuBtn"
                    aria-label="Toggle navigation"
                    class="inline-flex items-center justify-center rounded-full border border-white/20 p-2 text-white transition hover:bg-white/10 xl:hidden">
                <i class="fa-solid fa-bars text-base"></i>
            </button>
        </div>
    </nav>

    {{-- Mobile Menu Drawer --}}
    <div id="mobileMenu" class="mx-auto mt-2 hidden max-w-7xl rounded-2xl border border-white/20 bg-[#0e1f3d]/95 p-4 text-slate-200 shadow-xl backdrop-blur-xl xl:hidden">
        <ul class="space-y-1">
            <li>
                <a href="{{ route('home') }}"
                   class="block rounded-xl px-3 py-2 text-sm font-semibold {{ request()->routeIs('home') ? 'bg-white/15 text-[#5ee0ff]' : 'text-slate-200 hover:bg-white/10' }}">
                    Home
                </a>
            </li>

            {{-- Mobile Job Search Accordion --}}
            <li>
                <button type="button"
                        data-mobile-dropdown="mobileJobSearch"
                        class="flex w-full items-center justify-between rounded-xl px-3 py-2 text-sm font-semibold text-slate-200 hover:bg-white/10">
                    <span>Job Search</span>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform"></i>
                </button>
                <ul id="mobileJobSearch" class="mt-1 hidden space-y-1 pl-4">
                    <li><a href="{{ route('jobs.search', ['mode' => 'advance']) }}" class="block rounded-lg px-3 py-2 text-sm text-slate-300 hover:bg-white/10 hover:text-white">Advance Search</a></li>
                    <li><a href="{{ route('jobs.search', ['mode' => 'company']) }}" class="block rounded-lg px-3 py-2 text-sm text-slate-300 hover:bg-white/10 hover:text-white">Job By Company</a></li>
                    <li><a href="{{ route('jobs.search', ['mode' => 'function']) }}" class="block rounded-lg px-3 py-2 text-sm text-slate-300 hover:bg-white/10 hover:text-white">Job By Function</a></li>
                    <li><a href="{{ route('jobs.search', ['mode' => 'title']) }}" class="block rounded-lg px-3 py-2 text-sm text-slate-300 hover:bg-white/10 hover:text-white">Job By Title</a></li>
                </ul>
            </li>

            <li><a href="{{ route('events.index') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold {{ request()->routeIs('events.*') ? 'bg-white/15 text-[#5ee0ff]' : 'text-slate-200 hover:bg-white/10' }}">Events</a></li>

            <li><a href="{{ route('companies.index') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold {{ request()->routeIs('companies.*') ? 'bg-white/15 text-[#5ee0ff]' : 'text-slate-200 hover:bg-white/10' }}">Company</a></li>
            <li><a href="{{ route('jobs.index') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold {{ request()->routeIs('jobs.*') ? 'bg-white/15 text-[#5ee0ff]' : 'text-slate-200 hover:bg-white/10' }}">Hiring Now</a></li>
            <li><a href="{{ route('about') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold {{ request()->routeIs('about') ? 'bg-white/15 text-[#5ee0ff]' : 'text-slate-200 hover:bg-white/10' }}">About Us</a></li>
            <li><a href="{{ route('contact') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold {{ request()->routeIs('contact') ? 'bg-white/15 text-[#5ee0ff]' : 'text-slate-200 hover:bg-white/10' }}">Contact</a></li>
        </ul>

        {{-- Mobile Auth Buttons --}}
        <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-white/15 pt-4 lg:hidden">
            @if (session()->has('applicant_id'))
                <span class="px-3 py-1.5 text-xs font-bold text-white">
                    <i class="fa-solid fa-user-graduate mr-1 text-[#5ee0ff]"></i> {{ session('applicant_name') }}
                </span>
                <a href="{{ route('applicant.dashboard') }}" class="rounded-full bg-white/15 px-3.5 py-1.5 text-xs font-bold text-white">
                    My Applications
                </a>
                <form action="{{ route('applicant.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="rounded-full bg-rose-500/20 px-4 py-1.5 text-xs font-bold text-rose-200 hover:bg-rose-500/30">
                        Sign Out
                    </button>
                </form>
            @elseif (session()->has('company_id'))
                <span class="px-3 py-1.5 text-xs font-bold text-white">
                    <i class="fa-solid fa-building mr-1 text-[#5ee0ff]"></i> {{ session('company_name') }}
                </span>
                <a href="{{ route('admin.dashboard') }}" class="rounded-full bg-brand px-3.5 py-1.5 text-xs font-bold text-white">
                    Employer Panel
                </a>
                <form action="{{ route('company.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="rounded-full bg-rose-500/20 px-4 py-1.5 text-xs font-bold text-rose-200 hover:bg-rose-500/30">
                        Sign Out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-full border border-white/20 px-4 py-1.5 text-xs font-bold text-white hover:bg-white/10">Sign In</a>
                <a href="{{ route('register') }}" class="rounded-full bg-brand px-4 py-1.5 text-xs font-bold text-white shadow-sm hover:bg-brand-dark">Create Account</a>
            @endif
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const menuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        menuBtn?.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        document.querySelectorAll('[data-mobile-dropdown]').forEach(btn => {
            btn.addEventListener('click', () => {
                const target = document.getElementById(btn.dataset.mobileDropdown);
                const icon = btn.querySelector('i');
                target?.classList.toggle('hidden');
                icon?.classList.toggle('rotate-180');
            });
        });
    });
</script>
@endif
