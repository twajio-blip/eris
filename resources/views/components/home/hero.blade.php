<section class="relative overflow-hidden bg-[linear-gradient(116deg,#ffffff_0%,#f7faff_52%,#edf4ff_100%)] py-11.5 md:py-14.5 lg:py-19">
    {{-- Background Grid & Ambient Glows --}}
    <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_right,rgba(23,105,232,0.045)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.045)_1px,transparent_1px)] bg-[size:42px_42px] [mask-image:radial-gradient(circle_at_72%_45%,#000_18%,transparent_72%)] [-webkit-mask-image:radial-gradient(circle_at_72%_45%,#000_18%,transparent_72%)]"></div>
    <div class="pointer-events-none absolute -left-25 top-[6%] h-60 w-60 rounded-full bg-[#cfe3ff]/45 blur-xs"></div>
    <div class="pointer-events-none absolute -right-17.5 -top-15 h-80 w-80 rounded-full bg-[#d4e2ff]/55 blur-xs"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-y-12 lg:grid-cols-12 lg:gap-x-8">

            {{-- Left Column: Copy & Search --}}
            <div class="lg:col-span-7">
                <h1 class="mb-4.5 font-head text-[clamp(42px,5vw,64px)] font-extrabold leading-[1.08] tracking-[-2.5px] text-navy motion-safe:[animation:heroFadeUp_0.6s_ease-out_both] md:tracking-[-2.8px]">
                    Your career.<br>
                    <span class="text-brand">Beyond a job.</span>
                </h1>

                <p class="mb-7 max-w-135 text-[15px] leading-[1.75] text-[#5b6b82] motion-safe:[animation:heroFadeUp_0.6s_ease-out_0.1s_both] md:text-[16px]">
                    Search jobs from employers hiring now, explore top companies, and apply directly — all in one place.
                </p>

                {{-- Multi-Field Search Bar --}}
                <form action="{{ route('jobs.index') }}" method="GET"
                      class="max-w-180 rounded-[18px] border border-[#e6edf8] bg-white p-2.25 shadow-[0_20px_55px_rgba(23,70,140,0.1)] motion-safe:[animation:heroFadeUp_0.6s_ease-out_0.2s_both]">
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

                        {{-- Company Select --}}
                        <div class="flex min-w-0 items-center gap-2.75 border-b border-[#edf0f5] px-3.5 py-2.25 min-[421px]:border-r-0 md:border-b-0 md:border-r">
                            <i class="fa-solid fa-building text-[16px] text-brand"></i>
                            <span class="block min-w-0 w-full">
                                <small class="mb-0.75 block text-[9px] font-extrabold tracking-[1px] text-[#93a0b2]">
                                    COMPANY
                                </small>
                                <select name="company"
                                        class="w-full min-w-0 border-0 bg-transparent font-sans text-[12px] font-semibold text-[#273a57] outline-none">
                                    <option value="">All Companies</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company->COMPANYID }}" {{ request('company') == $company->COMPANYID ? 'selected' : '' }}>
                                            {{ $company->COMPANYNAME }}
                                        </option>
                                    @endforeach
                                </select>
                            </span>
                        </div>

                        {{-- Category Select --}}
                        <div class="flex min-w-0 items-center gap-2.75 border-b border-[#edf0f5] px-3.5 py-2.25 min-[421px]:border-b-0">
                            <i class="fa-solid fa-layer-group text-[16px] text-brand"></i>
                            <span class="block min-w-0 w-full">
                                <small class="mb-0.75 block text-[9px] font-extrabold tracking-[1px] text-[#93a0b2]">
                                    CATEGORY
                                </small>
                                <select name="category"
                                        class="w-full min-w-0 border-0 bg-transparent font-sans text-[12px] font-semibold text-[#273a57] outline-none">
                                    <option value="">All Categories</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->CATEGORY }}" {{ request('category') == $category->CATEGORY ? 'selected' : '' }}>
                                            {{ $category->CATEGORY }}
                                        </option>
                                    @endforeach
                                </select>
                            </span>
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
                        <b class="text-[#7a8799]">Popular:</b>
                        @foreach ($categories->take(5) as $category)
                            <a href="{{ route('jobs.index', ['category' => $category->CATEGORY]) }}"
                               class="rounded-[20px] bg-brand-soft px-2 py-1.25 font-semibold text-[#3f587b] transition hover:text-brand min-[421px]:px-3 min-[421px]:py-1.5">
                                {{ $category->CATEGORY }}
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Trusted Companies --}}
                @if ($companies->isNotEmpty())
                    <div class="mt-7.5 flex flex-wrap items-center gap-3.5 border-t border-[#e9eff8] pt-4.5 text-[12px] text-[#8492a6] motion-safe:[animation:heroFadeUp_0.6s_ease-out_0.4s_both]">
                        <span>Trusted by top hiring employers</span>
                        <div class="flex flex-wrap items-center gap-4">
                            @foreach ($companies->take(5) as $company)
                                <a href="{{ route('jobs.index', ['company' => $company->COMPANYID]) }}"
                                   class="inline-flex items-center gap-1.25 text-[13px] font-bold text-[#6b7a90] transition hover:text-brand">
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
                <div class="relative flex min-h-102.5 items-center justify-center">
                    {{-- Ambient Orbs & Orbit Ring --}}
                    <div class="pointer-events-none absolute left-9.5 top-6 z-1 h-19.5 w-19.5 rounded-full bg-gradient-to-br from-[#bfe0ff] to-[#d5c5ff] opacity-85 motion-safe:[animation:heroOrbPulse_7s_ease-in-out_infinite]"></div>
                    <div class="pointer-events-none absolute bottom-4.5 right-8.5 z-1 h-24 w-24 rounded-full bg-gradient-to-br from-[#d7c7ff] to-[#b8dcff] opacity-75 motion-safe:[animation:heroOrbPulse_8s_ease-in-out_1.5s_infinite]"></div>
                    <div class="pointer-events-none absolute z-1 h-57.5 w-80 -rotate-[22deg] rounded-full border-2 border-[#82b2ff]/45 motion-safe:[animation:heroRingSpin_9s_ease-in-out_infinite] md:h-72.5 md:w-100"></div>

                    {{-- Center Circular Portrait --}}
                    <div class="relative z-2 h-70 w-70 rounded-full bg-gradient-to-br from-white via-[#dbe9ff] to-[#e4dcff] p-1.75 shadow-[0_28px_65px_rgba(22,62,128,0.16)] motion-safe:[animation:heroZoomIn_0.7s_ease-out_0.15s_both] md:h-85 md:w-85">
                        <img src="{{ asset('assets/images/hero-portrait.jpg') }}"
                             alt="Professional exploring career opportunities on ERIS"
                             class="block h-full w-full rounded-full object-cover">
                    </div>

                    {{-- Floating Featured Job Card (Top-Left) --}}
                    <div class="absolute left-0 top-16.5 z-3 w-52.5 rounded-[14px] border border-[#e8eff9] bg-white/95 px-3.5 py-3.25 shadow-[0_16px_40px_rgba(20,56,110,0.13)] backdrop-blur-[10px] transition-[transform,box-shadow] duration-200 hover:shadow-[0_20px_45px_rgba(20,56,110,0.18)] hover:[animation-play-state:paused] motion-safe:[animation:heroFromLeft_0.65s_cubic-bezier(0.22,1,0.36,1)_0.25s_both,heroFloat_5s_ease-in-out_0.95s_infinite] md:-left-4.5 md:w-58.75">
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

                    {{-- Floating Pill: New Jobs Today (Top-Right) --}}
                    <div class="absolute right-0 top-7.5 z-3 flex items-center gap-2.25 rounded-xl border border-[#e8eff9] bg-white/95 px-3.5 py-2.5 shadow-[0_16px_40px_rgba(20,56,110,0.13)] backdrop-blur-[10px] transition-[transform,box-shadow] duration-200 hover:shadow-[0_20px_45px_rgba(20,56,110,0.18)] hover:[animation-play-state:paused] motion-safe:[animation:heroFromTop_0.65s_cubic-bezier(0.22,1,0.36,1)_0.35s_both,heroFloat_4.6s_ease-in-out_1.05s_infinite] md:-right-2">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-brand text-[12px] text-white">
                            <i class="fa-solid fa-briefcase"></i>
                        </span>
                        <b class="block text-[12px] leading-[1.2] text-[#183052]">{{ $stats['jobs'] }}+ New Jobs Today</b>
                    </div>

                    {{-- Floating Pill: Match Score (Bottom-Left) --}}
                    <div class="absolute bottom-16 left-0 z-3 flex items-center gap-2.25 rounded-xl border border-[#e8eff9] bg-white/95 px-3.5 py-2.5 shadow-[0_16px_40px_rgba(20,56,110,0.13)] backdrop-blur-[10px] transition-[transform,box-shadow] duration-200 hover:shadow-[0_20px_45px_rgba(20,56,110,0.18)] hover:[animation-play-state:paused] motion-safe:[animation:heroFromBottom_0.65s_cubic-bezier(0.22,1,0.36,1)_0.45s_both,heroFloat_5.4s_ease-in-out_1.15s_infinite] md:-left-2.5">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-brand-soft text-[12px] text-brand">
                            <i class="fa-solid fa-circle-check"></i>
                        </span>
                        <div>
                            <b class="block text-[12px] leading-[1.2] text-[#183052]">Match Score: 98%</b>
                            <small class="mt-0.5 block text-[10px] text-[#7c8b9e]">{{ $featuredJob->CATEGORY ?? 'Software Engineer' }}</small>
                        </div>
                    </div>

                    {{-- Floating Pill: Interview Scheduled (Bottom-Right) --}}
                    <div class="absolute bottom-6 right-0 z-3 flex items-center gap-2.25 rounded-xl border border-[#e8eff9] bg-white/95 px-3.5 py-2.5 shadow-[0_16px_40px_rgba(20,56,110,0.13)] backdrop-blur-[10px] transition-[transform,box-shadow] duration-200 hover:shadow-[0_20px_45px_rgba(20,56,110,0.18)] hover:[animation-play-state:paused] motion-safe:[animation:heroFromRight_0.65s_cubic-bezier(0.22,1,0.36,1)_0.55s_both,heroFloat_4.8s_ease-in-out_1.25s_infinite]">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-brand-soft text-[12px] text-brand">
                            <i class="fa-regular fa-calendar-check"></i>
                        </span>
                        <b class="block text-[12px] leading-[1.2] text-[#183052]">Interview Scheduled</b>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>