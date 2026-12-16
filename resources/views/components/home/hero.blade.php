<section id="heroSection" class="relative z-20 bg-[#0b1833] pt-28 pb-12 md:pt-32 md:pb-15 lg:pt-36 lg:pb-19">
    {{-- Clipped Background Wrapper (keeps video/grid contained without clipping dropdowns) --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <video autoplay muted loop playsinline preload="auto" poster="{{ asset('assets/images/hero_img.jpeg') }}"
               class="h-full w-full object-cover">
            <source src="{{ asset('assets/video/hero%20video.mp4') }}" type="video/mp4">
        </video>

        {{-- Readability Gradient Overlay & Subtle Grid --}}
        <div class="absolute inset-0 bg-[linear-gradient(105deg,rgba(9,20,44,0.88)_0%,rgba(14,32,68,0.78)_52%,rgba(12,40,94,0.62)_100%)]"></div>
        <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.04)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.04)_1px,transparent_1px)] bg-[size:42px_42px] [mask-image:radial-gradient(circle_at_72%_45%,#000_18%,transparent_72%)] [-webkit-mask-image:radial-gradient(circle_at_72%_45%,#000_18%,transparent_72%)]"></div>
    </div>

    <div class="relative z-10 container">
        <div class="grid grid-cols-1 items-center gap-y-12 lg:grid-cols-12 lg:gap-x-8">

            {{-- Left Column: Copy & Search --}}
            <div class="lg:col-span-7">
                <h1 class="mb-4.5 font-head text-[clamp(42px,5vw,64px)] font-extrabold leading-[1.08] tracking-[-2.5px] text-white drop-shadow-[0_2px_12px_rgba(0,0,0,0.35)] motion-safe:[animation:heroFadeUp_0.6s_ease-out_both] md:tracking-[-2.8px]">
                    Your career.<br>
                    <span class="text-[#5ee0ff]">Beyond a job.</span>
                </h1>

                <p class="mb-7 max-w-135 text-[15px] leading-[1.75] text-slate-200/95 motion-safe:[animation:heroFadeUp_0.6s_ease-out_0.1s_both] md:text-[16px]">
                    Search jobs from employers hiring now, explore top companies, and apply directly — all in one place.
                </p>

                {{-- Multi-Field Search Bar --}}
                <form action="{{ route('jobs.index') }}" method="GET"
                      class="relative z-40 max-w-180 rounded-[18px] border border-white/25 bg-white/95 p-2.25 shadow-[0_24px_60px_rgba(0,0,0,0.28)] backdrop-blur-md motion-safe:[animation:heroFadeUp_0.6s_ease-out_0.2s_both]">
                    <div class="grid grid-cols-1 items-center min-[421px]:grid-cols-2 md:grid-cols-[1.3fr_1fr_1fr_auto]">

                        {{-- Keyword Input --}}
                        <div class="flex min-w-0 items-center gap-2.75 border-b border-[#edf0f5] px-3.5 py-2.25 md:border-b-0 md:border-r">
                            <i class="fa-solid fa-magnifying-glass text-[16px] text-brand"></i>
                            <span class="block min-w-0 w-full">
                                <small class="mb-0.75 block text-[9px] font-extrabold tracking-[1px] text-[#93a0b2]">
                                    KEYWORD OR TITLE
                                </small>
                                <input type="text"
                                       name="q"
                                       placeholder="Job title, keyword, skill..."
                                       value="{{ request('q') }}"
                                       class="w-full min-w-0 border-0 bg-transparent font-sans text-[12px] font-semibold text-[#273a57] placeholder-[#9ba7b7] outline-none">
                            </span>
                        </div>

                        {{-- Location Custom Dropdown --}}
                        <div class="hero-dropdown relative flex min-w-0 items-center gap-2.75 border-b border-[#edf0f5] px-3.5 py-2.25 min-[421px]:border-r-0 md:border-b-0 md:border-r"
                             data-hero-dropdown>
                            <input type="hidden" name="location" value="{{ request('location') }}" data-dropdown-input>
                            <i class="fa-solid fa-location-dot text-[16px] text-brand"></i>
                            <div class="min-w-0 w-full">
                                <small class="mb-0.75 block text-[9px] font-extrabold tracking-[1px] text-[#93a0b2]">
                                    LOCATION
                                </small>
                                <button type="button"
                                        data-dropdown-trigger
                                        aria-expanded="false"
                                        class="flex w-full cursor-pointer items-center justify-between gap-2 bg-transparent text-left font-sans text-[12px] font-semibold text-[#273a57] outline-none">
                                    <span class="truncate" data-dropdown-label>{{ request('location') ?: 'All Locations' }}</span>
                                    <i class="fa-solid fa-chevron-down text-[10px] text-[#7b899d] transition-transform duration-200" data-dropdown-chevron></i>
                                </button>
                            </div>
                            <div data-dropdown-menu
                                 class="hidden absolute left-0 top-full z-50 mt-2 w-64 overflow-hidden rounded-2xl border border-[#e4ecf8] bg-white shadow-[0_20px_50px_rgba(14,31,61,0.22)]">
                                <div class="border-b border-[#eef2f8] p-2">
                                    <div class="flex items-center gap-2 rounded-xl bg-[#f5f8fd] px-2.5 py-1.5">
                                        <i class="fa-solid fa-magnifying-glass text-[11px] text-[#8a99ad]"></i>
                                        <input type="text"
                                               data-dropdown-search
                                               placeholder="Search location..."
                                               class="w-full border-0 bg-transparent text-[12px] font-medium text-[#273a57] placeholder-[#9ba7b7] outline-none">
                                    </div>
                                </div>
                                <ul class="max-h-60 overflow-y-auto p-1.5">
                                    <li data-dropdown-item data-search-text="all locations">
                                        <button type="button"
                                                data-dropdown-option
                                                data-value=""
                                                data-label="All Locations"
                                                class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-3 py-2 text-left text-[12px] font-semibold transition hover:bg-[#eef4ff] hover:text-brand {{ !request('location') ? 'bg-[#eef4ff] text-brand' : 'text-[#273a57]' }}">
                                            <span>All Locations</span>
                                            <span class="rounded-full bg-[#f1f5fb] px-2 py-0.5 text-[10px] font-bold text-[#64748b]">{{ $stats['jobs'] ?? 0 }}</span>
                                        </button>
                                    </li>
                                    @foreach ($locations as $location)
                                        @php
                                            $isSelected = request('location') == $location->LOCATION;
                                            $locCount = $locationJobCounts[$location->LOCATION] ?? 0;
                                        @endphp
                                        <li data-dropdown-item data-search-text="{{ strtolower($location->LOCATION) }}">
                                            <button type="button"
                                                    data-dropdown-option
                                                    data-value="{{ $location->LOCATION }}"
                                                    data-label="{{ $location->LOCATION }}"
                                                    class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-3 py-2 text-left text-[12px] font-medium transition hover:bg-[#eef4ff] hover:text-brand {{ $isSelected ? 'bg-[#eef4ff] font-semibold text-brand' : 'text-[#273a57]' }}">
                                                <span class="truncate">{{ $location->LOCATION }}</span>
                                                <span class="shrink-0 rounded-full bg-[#f1f5fb] px-2 py-0.5 text-[10px] font-bold text-[#64748b]">{{ $locCount }}</span>
                                            </button>
                                        </li>
                                    @endforeach
                                    <li data-dropdown-empty class="hidden px-3 py-3 text-center text-[11px] text-[#8a99ad]">
                                        No locations found
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- Category Custom Dropdown --}}
                        <div class="hero-dropdown relative flex min-w-0 items-center gap-2.75 border-b border-[#edf0f5] px-3.5 py-2.25 min-[421px]:border-b-0"
                             data-hero-dropdown>
                            <input type="hidden" name="category" value="{{ request('category') }}" data-dropdown-input>
                            <i class="fa-solid fa-layer-group text-[16px] text-brand"></i>
                            <div class="min-w-0 w-full">
                                <small class="mb-0.75 block text-[9px] font-extrabold tracking-[1px] text-[#93a0b2]">
                                    CATEGORY
                                </small>
                                <button type="button"
                                        data-dropdown-trigger
                                        aria-expanded="false"
                                        class="flex w-full cursor-pointer items-center justify-between gap-2 bg-transparent text-left font-sans text-[12px] font-semibold text-[#273a57] outline-none">
                                    <span class="truncate" data-dropdown-label>{{ request('category') ?: 'All Categories' }}</span>
                                    <i class="fa-solid fa-chevron-down text-[10px] text-[#7b899d] transition-transform duration-200" data-dropdown-chevron></i>
                                </button>
                            </div>
                            <div data-dropdown-menu
                                 class="hidden absolute left-0 top-full z-50 mt-2 w-64 overflow-hidden rounded-2xl border border-[#e4ecf8] bg-white shadow-[0_20px_50px_rgba(14,31,61,0.22)]">
                                <div class="border-b border-[#eef2f8] p-2">
                                    <div class="flex items-center gap-2 rounded-xl bg-[#f5f8fd] px-2.5 py-1.5">
                                        <i class="fa-solid fa-magnifying-glass text-[11px] text-[#8a99ad]"></i>
                                        <input type="text"
                                               data-dropdown-search
                                               placeholder="Search category..."
                                               class="w-full border-0 bg-transparent text-[12px] font-medium text-[#273a57] placeholder-[#9ba7b7] outline-none">
                                    </div>
                                </div>
                                <ul class="max-h-60 overflow-y-auto p-1.5">
                                    <li data-dropdown-item data-search-text="all categories">
                                        <button type="button"
                                                data-dropdown-option
                                                data-value=""
                                                data-label="All Categories"
                                                class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-3 py-2 text-left text-[12px] font-semibold transition hover:bg-[#eef4ff] hover:text-brand {{ !request('category') ? 'bg-[#eef4ff] text-brand' : 'text-[#273a57]' }}">
                                            <span>All Categories</span>
                                            <span class="rounded-full bg-[#f1f5fb] px-2 py-0.5 text-[10px] font-bold text-[#64748b]">{{ $stats['jobs'] ?? 0 }}</span>
                                        </button>
                                    </li>
                                    @foreach ($categories as $category)
                                        @php
                                            $isSelected = request('category') == $category->CATEGORY;
                                            $catCount = $categoryJobCounts[$category->CATEGORY] ?? 0;
                                        @endphp
                                        <li data-dropdown-item data-search-text="{{ strtolower($category->CATEGORY) }}">
                                            <button type="button"
                                                    data-dropdown-option
                                                    data-value="{{ $category->CATEGORY }}"
                                                    data-label="{{ $category->CATEGORY }}"
                                                    class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-3 py-2 text-left text-[12px] font-medium transition hover:bg-[#eef4ff] hover:text-brand {{ $isSelected ? 'bg-[#eef4ff] font-semibold text-brand' : 'text-[#273a57]' }}">
                                                <span class="truncate">{{ $category->CATEGORY }}</span>
                                                <span class="shrink-0 rounded-full bg-[#f1f5fb] px-2 py-0.5 text-[10px] font-bold text-[#64748b]">{{ $catCount }}</span>
                                            </button>
                                        </li>
                                    @endforeach
                                    <li data-dropdown-empty class="hidden px-3 py-3 text-center text-[11px] text-[#8a99ad]">
                                        No categories found
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit"
                                class="mt-2 inline-flex items-center justify-center whitespace-nowrap rounded-xl bg-brand px-2.5 py-3 text-[13px] font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark min-[421px]:m-1.75 md:m-0 md:px-5 md:py-3.5">
                            <i class="fa-solid fa-magnifying-glass mr-1"></i> Find Jobs
                        </button>
                    </div>
                </form>

                {{-- Popular Category Pills --}}
                @if ($categories->isNotEmpty())
                    <div class="mt-4.5 flex flex-wrap items-center gap-1.5 text-[11px] motion-safe:[animation:heroFadeUp_0.6s_ease-out_0.3s_both] min-[421px]:gap-2">
                        <b class="text-slate-200">Popular:</b>
                        @foreach ($categories->take(5) as $category)
                            <a href="{{ route('jobs.index', ['category' => $category->CATEGORY]) }}"
                               class="rounded-[20px] border border-white/20 bg-white/15 px-2 py-1.25 font-semibold text-white backdrop-blur-xs transition hover:bg-white/25 hover:text-white min-[421px]:px-3 min-[421px]:py-1.5">
                                {{ $category->CATEGORY }}
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Trusted Companies --}}
                @if ($companies->isNotEmpty())
                    <div class="mt-7.5 flex flex-wrap items-center gap-3.5 border-t border-white/20 pt-4.5 text-[12px] text-slate-300 motion-safe:[animation:heroFadeUp_0.6s_ease-out_0.4s_both]">
                        <span>Trusted by top hiring employers</span>
                        <div class="flex flex-wrap items-center gap-4">
                            @foreach ($companies->take(5) as $company)
                                <a href="{{ route('jobs.index', ['company' => $company->COMPANYID]) }}"
                                   class="inline-flex items-center gap-1.25 text-[13px] font-bold text-white/90 transition hover:text-[#5ee0ff]">
                                    <i class="fa-solid fa-building"></i> {{ $company->COMPANYNAME }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Right Column: Visual Showcase & Floating Cards --}}
            <div class="mt-5 lg:col-span-5 lg:mt-0">
                @php
                    $featuredJob = $latestJobs->first();
                @endphp
                <div id="heroParallaxScene" class="relative flex min-h-102.5 items-center justify-center [perspective:1000px]">
                    {{-- Ambient Orbs & Orbit Ring --}}
                    <div class="pointer-events-none absolute left-9.5 top-6 z-1 h-19.5 w-19.5 rounded-full bg-gradient-to-br from-[#bfe0ff] to-[#d5c5ff] opacity-85 motion-safe:[animation:heroOrbPulse_7s_ease-in-out_infinite]"></div>
                    <div class="pointer-events-none absolute bottom-4.5 right-8.5 z-1 h-24 w-24 rounded-full bg-gradient-to-br from-[#d7c7ff] to-[#b8dcff] opacity-75 motion-safe:[animation:heroOrbPulse_8s_ease-in-out_1.5s_infinite]"></div>
                    <div class="pointer-events-none absolute z-1 h-57.5 w-80 -rotate-[22deg] rounded-full border-2 border-[#82b2ff]/45 motion-safe:[animation:heroRingSpin_9s_ease-in-out_infinite] md:h-72.5 md:w-100"></div>

                    {{-- Center Circular Portrait (Gyro / Mouse Parallax Wrapper) --}}
                    <div id="heroPortraitGyro" class="relative z-2 will-change-transform">
                        <div class="h-70 w-70 rounded-full bg-gradient-to-br from-white via-[#dbe9ff] to-[#e4dcff] p-1.75 shadow-[0_28px_65px_rgba(22,62,128,0.16)] motion-safe:[animation:heroZoomIn_0.7s_ease-out_0.15s_both] md:h-85 md:w-85">
                            <img src="{{ asset('assets/images/hero_img.jpeg') }}"
                                 alt="Professional exploring career opportunities on ERIS"
                                 class="block h-full w-full rounded-full object-cover">
                        </div>
                    </div>

                    {{-- Floating Featured Job Card (Top-Left) --}}
                    <div data-gyro-layer="22" class="absolute left-0 top-16.5 z-3 w-52.5 will-change-transform md:-left-4.5 md:w-58.75">
                        <div class="rounded-[14px] border border-[#e8eff9] bg-white/95 px-3.5 py-3.25 shadow-[0_16px_40px_rgba(20,56,110,0.13)] backdrop-blur-[10px] transition-[transform,box-shadow] duration-200 hover:shadow-[0_20px_45px_rgba(20,56,110,0.18)] hover:[animation-play-state:paused] motion-safe:[animation:heroFromLeft_0.65s_cubic-bezier(0.22,1,0.36,1)_0.25s_both,heroFloat_5s_ease-in-out_0.95s_infinite]">
                            <div class="flex items-start gap-2.5">
                                <span class="grid h-7.5 w-7.5 shrink-0 place-items-center rounded-[9px] bg-navy text-[12px] text-white">
                                    <i class="fa-solid fa-briefcase"></i>
                                </span>
                                <div>
                                    <b class="block text-[12px] leading-[1.25] text-[#152b4b]">
                                        {{ $featuredJob->OCCUPATIONTITLE ?? 'Senior Product Designer' }}
                                    </b>
                                    <small class="mt-0.5 block text-[10px] text-[#7b899d]">
                                        @if ($featuredJob)
                                            {{ number_format($featuredJob->SALARIES, 0) }} · {{ $featuredJob->CATEGORY }} · {{ $featuredJob->DURATION_EMPLOYEMENT }}
                                        @else
                                            $135,000 - $160,000 · Remote · Full-time
                                        @endif
                                    </small>
                                </div>
                            </div>
                            <a href="{{ $featuredJob ? route('jobs.show', $featuredJob) : route('jobs.index') }}"
                               class="mt-2 block w-full rounded-lg bg-brand px-3 py-1.5 text-center text-[13px] font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark">
                                Apply
                            </a>
                        </div>
                    </div>

                    {{-- Floating Pill: New Jobs Today (Top-Right) --}}
                    <div data-gyro-layer="-18" class="absolute right-0 top-7.5 z-3 will-change-transform md:-right-2">
                        <div class="flex items-center gap-2.25 rounded-xl border border-[#e8eff9] bg-white/95 px-3.5 py-2.5 shadow-[0_16px_40px_rgba(20,56,110,0.13)] backdrop-blur-[10px] transition-[transform,box-shadow] duration-200 hover:shadow-[0_20px_45px_rgba(20,56,110,0.18)] hover:[animation-play-state:paused] motion-safe:[animation:heroFromTop_0.65s_cubic-bezier(0.22,1,0.36,1)_0.35s_both,heroFloat_4.6s_ease-in-out_1.05s_infinite]">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-brand text-[12px] text-white">
                                <i class="fa-solid fa-briefcase"></i>
                            </span>
                            <b class="block text-[12px] leading-[1.2] text-[#183052]">{{ $stats['jobs'] }}+ New Jobs Today</b>
                        </div>
                    </div>

                    {{-- Floating Pill: Match Score (Bottom-Left) --}}
                    <div data-gyro-layer="-20" class="absolute bottom-16 left-0 z-3 will-change-transform md:-left-2.5">
                        <div class="flex items-center gap-2.25 rounded-xl border border-[#e8eff9] bg-white/95 px-3.5 py-2.5 shadow-[0_16px_40px_rgba(20,56,110,0.13)] backdrop-blur-[10px] transition-[transform,box-shadow] duration-200 hover:shadow-[0_20px_45px_rgba(20,56,110,0.18)] hover:[animation-play-state:paused] motion-safe:[animation:heroFromBottom_0.65s_cubic-bezier(0.22,1,0.36,1)_0.45s_both,heroFloat_5.4s_ease-in-out_1.15s_infinite]">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-brand-soft text-[12px] text-brand">
                                <i class="fa-solid fa-circle-check"></i>
                            </span>
                            <div>
                                <b class="block text-[12px] leading-[1.2] text-[#183052]">Match Score: 98%</b>
                                <small class="mt-0.5 block text-[10px] text-[#7c8b9e]">{{ $featuredJob->CATEGORY ?? 'Software Engineer' }}</small>
                            </div>
                        </div>
                    </div>

                    {{-- Floating Pill: Interview Scheduled (Bottom-Right) --}}
                    <div data-gyro-layer="18" class="absolute bottom-6 right-0 z-3 will-change-transform">
                        <div class="flex items-center gap-2.25 rounded-xl border border-[#e8eff9] bg-white/95 px-3.5 py-2.5 shadow-[0_16px_40px_rgba(20,56,110,0.13)] backdrop-blur-[10px] transition-[transform,box-shadow] duration-200 hover:shadow-[0_20px_45px_rgba(20,56,110,0.18)] hover:[animation-play-state:paused] motion-safe:[animation:heroFromRight_0.65s_cubic-bezier(0.22,1,0.36,1)_0.55s_both,heroFloat_4.8s_ease-in-out_1.25s_infinite]">
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-brand-soft text-[12px] text-brand">
                                <i class="fa-regular fa-calendar-check"></i>
                            </span>
                            <b class="block text-[12px] leading-[1.2] text-[#183052]">Interview Scheduled</b>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@push('scripts')
<script>
(() => {
    const dropdowns = Array.from(document.querySelectorAll('[data-hero-dropdown]'));
    if (!dropdowns.length) return;

    const closeAll = (except = null) => {
        dropdowns.forEach((dd) => {
            if (dd === except) return;
            dd.querySelector('[data-dropdown-menu]')?.classList.add('hidden');
            dd.querySelector('[data-dropdown-trigger]')?.setAttribute('aria-expanded', 'false');
            dd.querySelector('[data-dropdown-chevron]')?.classList.remove('rotate-180');
        });
    };

    dropdowns.forEach((dd) => {
        const trigger = dd.querySelector('[data-dropdown-trigger]');
        const menu = dd.querySelector('[data-dropdown-menu]');
        const searchInput = dd.querySelector('[data-dropdown-search]');
        const items = dd.querySelectorAll('[data-dropdown-item]');
        const emptyState = dd.querySelector('[data-dropdown-empty]');
        const input = dd.querySelector('[data-dropdown-input]');
        const label = dd.querySelector('[data-dropdown-label]');
        const chevron = dd.querySelector('[data-dropdown-chevron]');
        const options = dd.querySelectorAll('[data-dropdown-option]');

        menu?.addEventListener('click', (e) => e.stopPropagation());

        trigger?.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !menu.classList.contains('hidden');
            closeAll(dd);
            menu.classList.toggle('hidden', isOpen);
            trigger.setAttribute('aria-expanded', String(!isOpen));
            chevron?.classList.toggle('rotate-180', !isOpen);

            if (!isOpen && searchInput) {
                searchInput.value = '';
                items.forEach((item) => item.classList.remove('hidden'));
                emptyState?.classList.add('hidden');
                setTimeout(() => searchInput.focus(), 20);
            }
        });

        searchInput?.addEventListener('input', () => {
            const term = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;

            items.forEach((item) => {
                const match = !term || (item.dataset.searchText || '').includes(term);
                item.classList.toggle('hidden', !match);
                if (match) visibleCount++;
            });

            emptyState?.classList.toggle('hidden', visibleCount > 0);
        });

        options.forEach((opt) => {
            opt.addEventListener('click', () => {
                input.value = opt.dataset.value ?? '';
                label.textContent = opt.dataset.label ?? '';

                options.forEach((btn) => {
                    const active = btn === opt;
                    btn.classList.toggle('bg-[#eef4ff]', active);
                    btn.classList.toggle('text-brand', active);
                    btn.classList.toggle('font-semibold', active);
                    btn.classList.toggle('text-[#273a57]', !active);
                });

                closeAll();
            });
        });
    });

    document.addEventListener('click', () => closeAll());
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAll();
    });
})();

(() => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const section = document.getElementById('heroSection');
    const portrait = document.getElementById('heroPortraitGyro');
    const scene = document.getElementById('heroParallaxScene');
    const layers = Array.from(document.querySelectorAll('[data-gyro-layer]'));
    if (!section || !portrait || !scene) return;

    let targetX = 0;
    let targetY = 0;
    let currentX = 0;
    let currentY = 0;
    let rafId = null;

    const clamp = (val, min, max) => Math.max(min, Math.min(max, val));

    const tick = () => {
        currentX += (targetX - currentX) * 0.08;
        currentY += (targetY - currentY) * 0.08;

        const moveX = (currentX * 14).toFixed(2);
        const moveY = (currentY * 14).toFixed(2);
        const rotateY = (currentX * 8).toFixed(2);
        const rotateX = (-currentY * 8).toFixed(2);

        portrait.style.transform = `translate3d(${moveX}px, ${moveY}px, 0) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;

        layers.forEach((el) => {
            const depth = parseFloat(el.dataset.gyroLayer || '16');
            const lx = (currentX * depth).toFixed(2);
            const ly = (currentY * depth).toFixed(2);
            el.style.transform = `translate3d(${lx}px, ${ly}px, 0)`;
        });

        if (Math.abs(targetX - currentX) > 0.001 || Math.abs(targetY - currentY) > 0.001) {
            rafId = requestAnimationFrame(tick);
        } else {
            rafId = null;
        }
    };

    const scheduleTick = () => {
        if (!rafId) rafId = requestAnimationFrame(tick);
    };

    // Desktop Mouse Parallax
    section.addEventListener('mousemove', (e) => {
        const rect = section.getBoundingClientRect();
        targetX = clamp(((e.clientX - rect.left) / rect.width - 0.5) * 2, -1, 1);
        targetY = clamp(((e.clientY - rect.top) / rect.height - 0.5) * 2, -1, 1);
        scheduleTick();
    });

    section.addEventListener('mouseleave', () => {
        targetX = 0;
        targetY = 0;
        scheduleTick();
    });

    // Mobile Gyroscope (DeviceOrientation) Parallax
    const handleOrientation = (e) => {
        if (e.gamma === null || e.beta === null) return;
        // gamma: left/right [-90, 90], beta: front/back [-180, 180] (45deg neutral hold)
        targetX = clamp(e.gamma / 28, -1, 1);
        targetY = clamp((e.beta - 45) / 28, -1, 1);
        scheduleTick();
    };

    const enableGyro = () => {
        if (typeof DeviceOrientationEvent === 'undefined') return;
        if (typeof DeviceOrientationEvent.requestPermission === 'function') {
            const requestOnce = () => {
                DeviceOrientationEvent.requestPermission()
                    .then((state) => {
                        if (state === 'granted') {
                            window.addEventListener('deviceorientation', handleOrientation, { passive: true });
                        }
                    })
                    .catch(() => {});
                scene.removeEventListener('touchstart', requestOnce);
            };
            scene.addEventListener('touchstart', requestOnce, { passive: true, once: true });
        } else {
            window.addEventListener('deviceorientation', handleOrientation, { passive: true });
        }
    };

    enableGyro();
})();
</script>
@endpush