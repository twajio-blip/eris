<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Panel — ERIS')</title>

    {{-- Google Fonts & Font Awesome --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-[#f4f7fc] font-sans text-ink antialiased">
    @php
    $isCompany = session()->has('company_id');
    $companyId = session('company_id');

    $pendingCompanyCount = !$isCompany
    ? \App\Models\Company::where('COMPANYSTATUS', 'pending')->count()
    : 0;

    $pendingJobCount = !$isCompany
    ? \App\Models\Job::where('JOBSTATUS', 'pending')->count()
    : 0;

    $pendingApplicationCount = \App\Models\JobRegistration::where('PENDINGAPPLICATION', true)
    ->when($isCompany, fn ($q) => $q->where('COMPANYID', $companyId))
    ->count();
    @endphp

    <div class="flex min-h-screen">

        {{-- Mobile Sidebar Backdrop --}}
        <div id="admin-backdrop"
            onclick="toggleAdminSidebar()"
            class="fixed inset-0 z-30 hidden bg-slate-900/50 backdrop-blur-xs lg:hidden"></div>

        {{-- Left Sidebar --}}
        <aside id="admin-sidebar"
            class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-[linear-gradient(180deg,#0b162d_0%,#0f2244_100%)] text-white transition-transform duration-200 lg:static lg:translate-x-0">

            {{-- Brand Header --}}
            <div class="flex h-16 items-center justify-between border-b border-white/10 px-5">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 text-white">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-[linear-gradient(135deg,#267df3,#0753c9)] text-base text-white shadow-[0_6px_14px_#1769e844]">
                        <i class="fa-solid fa-bolt"></i>
                    </span>
                    <span class="font-head text-lg font-extrabold leading-none tracking-[-0.8px]">
                        eris<span class="text-[#5b9dff]">{{ $isCompany ? 'employer' : 'admin' }}</span>
                        <small class="mt-0.5 block font-sans text-[8px] font-bold tracking-[1.4px] text-[#7b8aa2]">
                            {{ $isCompany ? 'COMPANY PORTAL' : 'CONTROL PANEL' }}
                        </small>
                    </span>
                </a>

                <button type="button" onclick="toggleAdminSidebar()" class="text-slate-400 hover:text-white lg:hidden">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            {{-- Navigation Links --}}
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5 text-xs font-semibold">
                <div class="px-3 pb-1.5 text-[10px] font-extrabold uppercase tracking-[1.5px] text-[#6d82a3]">
                    Overview
                </div>

                {{-- Dashboard --}}
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.dashboard') ? 'bg-brand text-white shadow-[0_6px_16px_rgba(23,105,232,0.35)]' : 'text-[#b2c2db] hover:bg-white/[0.07] hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-gauge-high w-4 text-center"></i>
                        <span>Dashboard</span>
                    </span>
                </a>

                {{-- Companies / My Company --}}
                <a href="{{ route('admin.companies.index') }}"
                    class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.companies.*') ? 'bg-brand text-white shadow-[0_6px_16px_rgba(23,105,232,0.35)]' : 'text-[#b2c2db] hover:bg-white/[0.07] hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-building w-4 text-center"></i>
                        <span>{{ $isCompany ? 'My Company' : 'Companies' }}</span>
                    </span>
                    @if (!$isCompany && $pendingCompanyCount > 0)
                    <span class="rounded-full bg-amber-400 px-2 py-0.5 text-[10px] font-extrabold text-slate-900">
                        {{ $pendingCompanyCount }}
                    </span>
                    @endif
                </a>

                <div class="px-3 pb-1.5 pt-5 text-[10px] font-extrabold uppercase tracking-[1.5px] text-[#6d82a3]">
                    Recruitment Modules
                </div>

                {{-- Vacancies / My Vacancies --}}
                <a href="{{ route('admin.jobs.index') }}"
                    class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.jobs.*') ? 'bg-brand text-white shadow-[0_6px_16px_rgba(23,105,232,0.35)]' : 'text-[#b2c2db] hover:bg-white/[0.07] hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-briefcase w-4 text-center"></i>
                        <span>{{ $isCompany ? 'My Vacancies' : 'Vacancies' }}</span>
                    </span>
                    @if (!$isCompany && $pendingJobCount > 0)
                    <span class="rounded-full bg-amber-400 px-2 py-0.5 text-[10px] font-extrabold text-slate-900">
                        {{ $pendingJobCount }}
                    </span>
                    @endif
                </a>

                {{-- Applications --}}
                <a href="{{ route('admin.applications.index') }}"
                    class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.applications.*') ? 'bg-brand text-white shadow-[0_6px_16px_rgba(23,105,232,0.35)]' : 'text-[#b2c2db] hover:bg-white/[0.07] hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-file-signature w-4 text-center"></i>
                        <span>Applications</span>
                    </span>
                    @if ($pendingApplicationCount > 0)
                    <span class="rounded-full bg-amber-400 px-2 py-0.5 text-[10px] font-extrabold text-slate-900">
                        {{ $pendingApplicationCount }}
                    </span>
                    @endif
                </a>

                @if (!$isCompany)
                {{-- Categories (Admin Only) --}}
                <a href="{{ route('admin.categories.index') }}"
                    class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.categories.*') ? 'bg-brand text-white shadow-[0_6px_16px_rgba(23,105,232,0.35)]' : 'text-[#b2c2db] hover:bg-white/[0.07] hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-layer-group w-4 text-center"></i>
                        <span>Categories</span>
                    </span>
                </a>

                {{-- Locations (Admin Only) --}}
                <a href="{{ route('admin.locations.index') }}"
                    class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.locations.*') ? 'bg-brand text-white shadow-[0_6px_16px_rgba(23,105,232,0.35)]' : 'text-[#b2c2db] hover:bg-white/[0.07] hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-location-dot w-4 text-center"></i>
                        <span>Locations</span>
                    </span>
                </a>

                {{-- Events & Circulars (Admin Only) --}}
                <a href="{{ route('admin.events.index') }}"
                    class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.events.*') ? 'bg-brand text-white shadow-[0_6px_16px_rgba(23,105,232,0.35)]' : 'text-[#b2c2db] hover:bg-white/[0.07] hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-calendar-days w-4 text-center"></i>
                        <span>Events &amp; Circulars</span>
                    </span>
                </a>

                {{-- Applicants (Admin Only) --}}
                <a href="{{ route('admin.applicants.index') }}"
                    class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.applicants.*') ? 'bg-brand text-white shadow-[0_6px_16px_rgba(23,105,232,0.35)]' : 'text-[#b2c2db] hover:bg-white/[0.07] hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-users w-4 text-center"></i>
                        <span>Applicants</span>
                    </span>
                </a>

                <div class="px-3 pb-1.5 pt-5 text-[10px] font-extrabold uppercase tracking-[1.5px] text-[#6d82a3]">
                    System
                </div>

                {{-- Admin Users (Admin Only) --}}
                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center justify-between rounded-xl px-3.5 py-2.5 transition {{ request()->routeIs('admin.users.*') ? 'bg-brand text-white shadow-[0_6px_16px_rgba(23,105,232,0.35)]' : 'text-[#b2c2db] hover:bg-white/[0.07] hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-user-shield w-4 text-center"></i>
                        <span>Admin Users</span>
                    </span>
                </a>
                @endif
            </nav>

            {{-- Bottom Public Site Shortcut --}}
            <div class="border-t border-white/10 p-4">
                <a href="{{ route('home') }}"
                    target="_blank"
                    class="flex items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/[0.06] px-3 py-2 text-xs font-bold text-[#cde0ff] transition hover:bg-white/15 hover:text-white">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span>View Public Portal</span>
                </a>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Top Navbar --}}
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-line bg-white/95 px-4 backdrop-blur-xs sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button"
                        onclick="toggleAdminSidebar()"
                        class="grid h-9 w-9 place-items-center rounded-lg border border-line text-ink hover:bg-slate-50 lg:hidden">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h1 class="font-head text-lg font-extrabold tracking-[-0.5px] text-[#142b4d]">
                        @yield('page_title', 'Dashboard')
                    </h1>
                </div>

                <div class="flex items-center gap-3">
                    @if (!$isCompany)
                    <a href="{{ route('admin.companies.index', ['status' => 'pending']) }}"
                        class="hidden items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-bold text-amber-800 transition hover:bg-amber-100 sm:inline-flex">
                        <i class="fa-solid fa-clock"></i>
                        <span>{{ $pendingCompanyCount }} Pending Companies</span>
                    </a>
                    @endif

                    <div class="flex items-center gap-2 rounded-full border border-line bg-slate-50 px-3 py-1.5 text-xs font-bold text-[#152b4b]">
                        <span class="grid h-6 w-6 place-items-center rounded-full bg-brand text-[10px] text-white">
                            <i class="fa-solid {{ $isCompany ? 'fa-building' : 'fa-user-tie' }}"></i>
                        </span>
                        <span>{{ $isCompany ? session('company_name') : session('admin_user_name', 'Administrator') }}</span>
                    </div>

                    <form action="{{ $isCompany ? route('company.logout') : route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="cursor-pointer rounded-full border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600 transition hover:bg-rose-100">
                            <i class="fa-solid fa-right-from-bracket mr-1"></i> Sign Out
                        </button>
                    </form>
                </div>
            </header>

            {{-- Page Body --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>

</html>