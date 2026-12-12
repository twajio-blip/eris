<header class="sticky top-0 z-50 border-b border-line bg-white/95 backdrop-blur-md">
    {{-- Top Utility Bar --}}
    <div class="hidden border-b border-line bg-slate-50 text-[13px] text-muted lg:block">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6">
                <span>
                    <i class="fa-solid fa-phone mr-1.5 text-brand"></i> Tel No.: 01911403919
                </span>
                <a href="mailto:info@cvadvertising.com" class="transition hover:text-brand">
                    <i class="fa-solid fa-envelope mr-1.5 text-brand"></i> Email: info@cvadvertising.com
                </a>
            </div>

            <div class="flex items-center gap-3">
                @if (session()->has('applicant_id'))
                    <span class="inline-flex items-center gap-1.5 font-semibold text-[#152b4b]">
                        <i class="fa-solid fa-user-graduate text-brand"></i>
                        {{ session('applicant_name') }}
                    </span>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('applicant.dashboard') }}" class="font-semibold text-brand transition hover:text-brand-dark">
                        <i class="fa-solid fa-folder-open mr-1"></i> My Applications
                    </a>
                    <span class="text-slate-300">|</span>
                    <form action="{{ route('applicant.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="cursor-pointer font-semibold text-rose-600 transition hover:text-rose-700">
                            <i class="fa-solid fa-right-from-bracket mr-1"></i> Sign Out
                        </button>
                    </form>
                @elseif (session()->has('company_id'))
                    <span class="inline-flex items-center gap-1.5 font-semibold text-[#152b4b]">
                        <i class="fa-solid fa-building text-brand"></i>
                        {{ session('company_name') }}
                    </span>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('admin.dashboard') }}" class="font-semibold text-brand transition hover:text-brand-dark">
                        <i class="fa-solid fa-gauge-high mr-1"></i> Employer Panel
                    </a>
                    <span class="text-slate-300">|</span>
                    <form action="{{ route('company.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="cursor-pointer font-semibold text-rose-600 transition hover:text-rose-700">
                            <i class="fa-solid fa-right-from-bracket mr-1"></i> Sign Out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="font-semibold text-[#152b4b] transition hover:text-brand">
                        <i class="fa-solid fa-right-to-bracket mr-1 text-brand"></i> Sign In
                    </a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('register') }}" class="font-semibold text-brand transition hover:text-brand-dark">
                        <i class="fa-solid fa-user-plus mr-1"></i> Create Account
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Main Navbar --}}
    <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-19.5 items-center justify-between">
            {{-- Brand Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-linear-to-br from-[#267df3] to-[#0753c9] text-lg text-white shadow-md shadow-brand/20">
                    <i class="fa-solid fa-bolt"></i>
                </span>
                <span class="font-head text-[22px] font-extrabold leading-none tracking-tight text-[#132b50]">
                    eris<span class="text-brand">jobs</span>
                    <small class="mt-1 block font-sans text-[8px] font-bold tracking-[1.5px] text-[#7b8aa2]">
                        CV ADVERTISING
                    </small>
                </span>
            </a>

            {{-- Desktop Menu (xl and up) --}}
            <ul class="hidden items-center gap-6 xl:flex">
                <li>
                    <a href="{{ route('home') }}"
                       class="py-2 text-sm font-semibold transition hover:text-brand {{ request()->routeIs('home') ? 'text-brand' : 'text-[#52627a]' }}">
                        Home
                    </a>
                </li>

                {{-- Job Search Hover Dropdown --}}
                <li class="group relative py-3">
                    <button type="button" class="flex items-center gap-1.5 text-sm font-semibold text-[#52627a] transition group-hover:text-brand">
                        Job Search
                        <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200 group-hover:rotate-180"></i>
                    </button>
                    <ul class="invisible absolute left-0 top-full z-50 w-56 translate-y-2 rounded-2xl border border-line bg-white p-2 opacity-0 shadow-xl shadow-slate-900/5 transition-all duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
                        <li>
                            <a href="{{ route('jobs.search', ['mode' => 'advance']) }}"
                               class="block rounded-xl px-3.5 py-2.5 text-[14px] font-medium text-ink transition hover:bg-brand-soft hover:text-brand">
                                Advance Search
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('jobs.search', ['mode' => 'company']) }}"
                               class="block rounded-xl px-3.5 py-2.5 text-[14px] font-medium text-ink transition hover:bg-brand-soft hover:text-brand">
                                Job By Company
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('jobs.search', ['mode' => 'function']) }}"
                               class="block rounded-xl px-3.5 py-2.5 text-[14px] font-medium text-ink transition hover:bg-brand-soft hover:text-brand">
                                Job By Function
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('jobs.search', ['mode' => 'title']) }}"
                               class="block rounded-xl px-3.5 py-2.5 text-[14px] font-medium text-ink transition hover:bg-brand-soft hover:text-brand">
                                Job By Title
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Popular Jobs Hover Dropdown --}}
                <li class="group relative py-3">
                    <button type="button" class="flex items-center gap-1.5 text-sm font-semibold text-[#52627a] transition group-hover:text-brand">
                        Popular Jobs
                        <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200 group-hover:rotate-180"></i>
                    </button>
                    <ul class="invisible absolute left-0 top-full z-50 max-h-80 w-60 translate-y-2 overflow-y-auto rounded-2xl border border-line bg-white p-2 opacity-0 shadow-xl shadow-slate-900/5 transition-all duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
                        @forelse ($navCategories ?? [] as $category)
                            <li>
                                <a href="{{ route('jobs.index', ['category' => $category->CATEGORY]) }}"
                                   class="block rounded-xl px-3.5 py-2.5 text-[14px] font-medium text-ink transition hover:bg-brand-soft hover:text-brand">
                                    {{ $category->CATEGORY }} Jobs
                                </a>
                            </li>
                        @empty
                            <li class="px-3.5 py-2 text-xs text-muted">No categories found</li>
                        @endforelse
                    </ul>
                </li>

                <li>
                    <a href="{{ route('companies.index') }}"
                       class="py-2 text-sm font-semibold transition hover:text-brand {{ request()->routeIs('companies.index') ? 'text-brand' : 'text-[#52627a]' }}">
                        Company
                    </a>
                </li>
                <li>
                    <a href="{{ route('jobs.index') }}"
                       class="py-2 text-sm font-semibold transition hover:text-brand {{ request()->routeIs('jobs.*') ? 'text-brand' : 'text-[#52627a]' }}">
                        Hiring Now
                    </a>
                </li>
                <li>
                    <a href="{{ route('about') }}"
                       class="py-2 text-sm font-semibold transition hover:text-brand {{ request()->routeIs('about') ? 'text-brand' : 'text-[#52627a]' }}">
                        About Us
                    </a>
                </li>
                <li>
                    <a href="{{ route('contact') }}"
                       class="py-2 text-sm font-semibold transition hover:text-brand {{ request()->routeIs('contact') ? 'text-brand' : 'text-[#52627a]' }}">
                        Contact
                    </a>
                </li>
            </ul>

            {{-- Mobile Hamburger Button --}}
            <button type="button"
                    id="mobileMenuBtn"
                    aria-label="Toggle navigation"
                    class="inline-flex items-center justify-center rounded-xl border border-line p-2.5 text-ink transition hover:bg-slate-50 xl:hidden">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
        </div>

        {{-- Mobile Menu Drawer --}}
        <div id="mobileMenu" class="hidden border-t border-line pb-5 pt-3 xl:hidden">
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('home') }}"
                       class="block rounded-xl px-3 py-2 text-sm font-semibold {{ request()->routeIs('home') ? 'bg-brand-soft text-brand' : 'text-[#52627a] hover:bg-slate-50' }}">
                        Home
                    </a>
                </li>

                {{-- Mobile Job Search Accordion --}}
                <li>
                    <button type="button"
                            data-mobile-dropdown="mobileJobSearch"
                            class="flex w-full items-center justify-between rounded-xl px-3 py-2 text-sm font-semibold text-[#52627a] hover:bg-slate-50">
                        <span>Job Search</span>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform"></i>
                    </button>
                    <ul id="mobileJobSearch" class="mt-1 hidden space-y-1 pl-4">
                        <li><a href="{{ route('jobs.search', ['mode' => 'advance']) }}" class="block rounded-lg px-3 py-2 text-sm text-ink hover:bg-brand-soft hover:text-brand">Advance Search</a></li>
                        <li><a href="{{ route('jobs.search', ['mode' => 'company']) }}" class="block rounded-lg px-3 py-2 text-sm text-ink hover:bg-brand-soft hover:text-brand">Job By Company</a></li>
                        <li><a href="{{ route('jobs.search', ['mode' => 'function']) }}" class="block rounded-lg px-3 py-2 text-sm text-ink hover:bg-brand-soft hover:text-brand">Job By Function</a></li>
                        <li><a href="{{ route('jobs.search', ['mode' => 'title']) }}" class="block rounded-lg px-3 py-2 text-sm text-ink hover:bg-brand-soft hover:text-brand">Job By Title</a></li>
                    </ul>
                </li>

                {{-- Mobile Popular Jobs Accordion --}}
                <li>
                    <button type="button"
                            data-mobile-dropdown="mobilePopularJobs"
                            class="flex w-full items-center justify-between rounded-xl px-3 py-2 text-sm font-semibold text-[#52627a] hover:bg-slate-50">
                        <span>Popular Jobs</span>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform"></i>
                    </button>
                    <ul id="mobilePopularJobs" class="mt-1 hidden space-y-1 pl-4">
                        @forelse ($navCategories ?? [] as $category)
                            <li>
                                <a href="{{ route('jobs.index', ['category' => $category->CATEGORY]) }}"
                                   class="block rounded-lg px-3 py-2 text-sm text-ink hover:bg-brand-soft hover:text-brand">
                                    {{ $category->CATEGORY }} Jobs
                                </a>
                            </li>
                        @empty
                            <li class="px-3 py-1.5 text-xs text-muted">No categories found</li>
                        @endforelse
                    </ul>
                </li>

                <li><a href="{{ route('companies.index') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold {{ request()->routeIs('companies.index') ? 'bg-brand-soft text-brand' : 'text-[#52627a] hover:bg-slate-50' }}">Company</a></li>
                <li><a href="{{ route('jobs.index') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold {{ request()->routeIs('jobs.*') ? 'bg-brand-soft text-brand' : 'text-[#52627a] hover:bg-slate-50' }}">Hiring Now</a></li>
                <li><a href="{{ route('about') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold {{ request()->routeIs('about') ? 'bg-brand-soft text-brand' : 'text-[#52627a] hover:bg-slate-50' }}">About Us</a></li>
                <li><a href="{{ route('contact') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold {{ request()->routeIs('contact') ? 'bg-brand-soft text-brand' : 'text-[#52627a] hover:bg-slate-50' }}">Contact</a></li>
            </ul>

            {{-- Mobile Auth Buttons --}}
            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-line pt-4 lg:hidden">
                @if (session()->has('applicant_id'))
                    <span class="px-3 py-1.5 text-xs font-bold text-[#152b4b]">
                        <i class="fa-solid fa-user-graduate mr-1 text-brand"></i> {{ session('applicant_name') }}
                    </span>
                    <a href="{{ route('applicant.dashboard') }}" class="rounded-full bg-brand-soft px-3.5 py-1.5 text-xs font-bold text-brand">
                        My Applications
                    </a>
                    <form action="{{ route('applicant.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="rounded-full bg-rose-50 px-4 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-100">
                            Sign Out
                        </button>
                    </form>
                @elseif (session()->has('company_id'))
                    <span class="px-3 py-1.5 text-xs font-bold text-[#152b4b]">
                        <i class="fa-solid fa-building mr-1 text-brand"></i> {{ session('company_name') }}
                    </span>
                    <a href="{{ route('admin.dashboard') }}" class="rounded-full bg-brand-soft px-3.5 py-1.5 text-xs font-bold text-brand">
                        Employer Panel
                    </a>
                    <form action="{{ route('company.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="rounded-full bg-rose-50 px-4 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-100">
                            Sign Out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg border border-line px-3.5 py-1.5 text-xs font-bold text-[#152b4b] hover:border-brand hover:text-brand">Sign In</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-brand px-4 py-1.5 text-xs font-bold text-white shadow-sm hover:bg-brand-dark">Create Account</a>
                @endif
            </div>
        </div>
    </nav>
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