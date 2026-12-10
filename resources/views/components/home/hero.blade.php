<section class="relative overflow-hidden bg-[linear-gradient(116deg,#ffffff_0%,#f7faff_52%,#edf4ff_100%)] py-[46px] md:py-[58px] lg:py-[76px]">
    {{-- Background Grid & Ambient Glows --}}
    <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_right,rgba(23,105,232,0.045)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.045)_1px,transparent_1px)] bg-[size:42px_42px] [mask-image:radial-gradient(circle_at_72%_45%,#000_18%,transparent_72%)] [-webkit-mask-image:radial-gradient(circle_at_72%_45%,#000_18%,transparent_72%)]"></div>
    <div class="pointer-events-none absolute -left-[100px] top-[6%] h-[240px] w-[240px] rounded-full bg-[#cfe3ff]/45 blur-[8px]"></div>
    <div class="pointer-events-none absolute -right-[70px] -top-[60px] h-[320px] w-[320px] rounded-full bg-[#d4e2ff]/55 blur-[8px]"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-y-12 lg:grid-cols-12 lg:gap-x-8">

            {{-- Left Column: Copy & Search --}}
            <div class="lg:col-span-7">
                <h1 class="mb-[18px] font-head text-[clamp(42px,5vw,64px)] font-extrabold leading-[1.08] tracking-[-2.5px] text-navy motion-safe:[animation:heroFadeUp_0.6s_ease-out_both] md:tracking-[-2.8px]">
                    Your career.<br>
                    <span class="text-brand">Beyond a job.</span>
                </h1>

                <p class="mb-7 max-w-[540px] text-[15px] leading-[1.75] text-[#5b6b82] motion-safe:[animation:heroFadeUp_0.6s_ease-out_0.1s_both] md:text-[16px]">
                    Search jobs from employers hiring now, explore top companies, and apply directly — all in one place.
                </p>

                {{-- Multi-Field Search Bar --}}
                <form action="{{ route('jobs.index') }}" method="GET"
                      class="max-w-[720px] rounded-[18px] border border-[#e6edf8] bg-white p-[9px] shadow-[0_20px_55px_rgba(23,70,140,0.1)] motion-safe:[animation:heroFadeUp_0.6s_ease-out_0.2s_both]">
                    <div class="grid grid-cols-1 items-center min-[421px]:grid-cols-2 md:grid-cols-[1.3fr_1fr_1fr_auto]">

                        {{-- Keyword Input --}}
                        <div class="flex min-w-0 items-center gap-[11px] border-b border-[#edf0f5] px-[14px] py-[9px] md:border-b-0 md:border-r">
                            <i class="fa-solid fa-magnifying-glass text-[16px] text-brand"></i>
                            <span class="block min-w-0 w-full">
                                <small class="mb-[3px] block text-[9px] font-extrabold tracking-[1px] text-[#93a0b2]">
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
                        <div class="flex min-w-0 items-center gap-[11px] border-b border-[#edf0f5] px-[14px] py-[9px] min-[421px]:border-r-0 md:border-b-0 md:border-r">
                            <i class="fa-solid fa-building text-[16px] text-brand"></i>
                            <span class="block min-w-0 w-full">
                                <small class="mb-[3px] block text-[9px] font-extrabold tracking-[1px] text-[#93a0b2]">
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
                        <div class="flex min-w-0 items-center gap-[11px] border-b border-[#edf0f5] px-[14px] py-[9px] min-[421px]:border-b-0">
                            <i class="fa-solid fa-layer-group text-[16px] text-brand"></i>
                            <span class="block min-w-0 w-full">
                                <small class="mb-[3px] block text-[9px] font-extrabold tracking-[1px] text-[#93a0b2]">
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
                                class="mt-2 inline-flex items-center justify-center whitespace-nowrap rounded-[12px] bg-brand px-[10px] py-[12px] text-[13px] font-bold text-white shadow-[0_7px_16px_#1769e822] transition hover:bg-brand-dark min-[421px]:m-[7px] md:m-0 md:px-[20px] md:py-[14px]">
                            <i class="fa-solid fa-magnifying-glass mr-1"></i> Find Jobs
                        </button>
                    </div>
                </form>

                {{-- Popular Category Pills --}}
                @if ($categories->isNotEmpty())
                    <div class="mt-[18px] flex flex-wrap items-center gap-[6px] text-[11px] motion-safe:[animation:heroFadeUp_0.6s_ease-out_0.3s_both] min-[421px]:gap-[8px]">
                        <b class="text-[#7a8799]">Popular:</b>
                        @foreach ($categories->take(5) as $category)
                            <a href="{{ route('jobs.index', ['category' => $category->CATEGORY]) }}"
                               class="rounded-[20px] bg-brand-soft px-[8px] py-[5px] font-semibold text-[#3f587b] transition hover:text-brand min-[421px]:px-[12px] min-[421px]:py-[6px]">
                                {{ $category->CATEGORY }}
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Trusted Companies --}}
                @if ($companies->isNotEmpty())
                    <div class="mt-[30px] flex flex-wrap items-center gap-[14px] border-t border-[#e9eff8] pt-[18px] text-[12px] text-[#8492a6] motion-safe:[animation:heroFadeUp_0.6s_ease-out_0.4s_both]">
                        <span>Trusted by top hiring employers</span>
                        <div class="flex flex-wrap items-center gap-[16px]">
                            @foreach ($companies->take(5) as $company)
                                <a href="{{ route('jobs.index', ['company' => $company->COMPANYID]) }}"
                                   class="inline-flex items-center gap-[5px] text-[13px] font-bold text-[#6b7a90] transition hover:text-brand">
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
                <div class="relative flex min-h-[410px] items-center justify-center">
                    {{-- Ambient Orbs & Orbit Ring --}}
                    <div class="pointer-events-none absolute left-[38px] top-[24px] z-[1] h-[78px] w-[78px] rounded-full bg-gradient-to-br from-[#bfe0ff] to-[#d5c5ff] opacity-85 motion-safe:[animation:heroOrbPulse_7s_ease-in-out_infinite]"></div>
                    <div class="pointer-events-none absolute bottom-[18px] right-[34px] z-[1] h-[96px] w-[96px] rounded-full bg-gradient-to-br from-[#d7c7ff] to-[#b8dcff] opacity-75 motion-safe:[animation:heroOrbPulse_8s_ease-in-out_1.5s_infinite]"></div>
                    <div class="pointer-events-none absolute z-[1] h-[230px] w-[320px] -rotate-[22deg] rounded-full border-2 border-[#82b2ff]/45 motion-safe:[animation:heroRingSpin_9s_ease-in-out_infinite] md:h-[290px] md:w-[400px]"></div>

                    {{-- Center Circular Portrait --}}
                    <div class="relative z-[2] h-[280px] w-[280px] rounded-full bg-gradient-to-br from-white via-[#dbe9ff] to-[#e4dcff] p-[7px] shadow-[0_28px_65px_rgba(22,62,128,0.16)] motion-safe:[animation:heroZoomIn_0.7s_ease-out_0.15s_both] md:h-[340px] md:w-[340px]">
                        <img src="{{ asset('assets/images/hero-portrait.jpg') }}"
                             alt="Professional exploring career opportunities on ERIS"
                             class="block h-full w-full rounded-full object-cover">
                    </div>

                    {{-- Floating Featured Job Card (Top-Left) --}}
                    <div class="absolute left-0 top-[66px] z-[3] w-[210px] rounded-[14px] border border-[#e8eff9] bg-white/95 px-[14px] py-[13px] shadow-[0_16px_40px_rgba(20,56,110,0.13)] backdrop-blur-[10px] transition-[transform,box-shadow] duration-200 hover:shadow-[0_20px_45px_rgba(20,56,110,0.18)] hover:[animation-play-state:paused] motion-safe:[animation:heroFromLeft_0.65s_cubic-bezier(0.22,1,0.36,1)_0.25s_both,heroFloat_5s_ease-in-out_0.95s_infinite] md:-left-[18px] md:w-[235px]">
                        <div class="flex items-start gap-[10px]">
                            <span class="grid h-[30px] w-[30px] shrink-0 place-items-center rounded-[9px] bg-navy text-[12px] text-white">
                                <i class="fa-solid fa-briefcase"></i>
                            </span>
                            <div>
                                <b class="block text-[12px] leading-[1.25] text-[#152b4b]">
                                    {{ $featuredJob->OCCUPATIONTITLE ?? 'Senior Product Designer' }}
                                </b>
                                <small class="mt-[2px] block text-[10px] text-[#7b899d]">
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
                    <div class="absolute right-0 top-[30px] z-[3] flex items-center gap-[9px] rounded-[12px] border border-[#e8eff9] bg-white/95 px-[14px] py-[10px] shadow-[0_16px_40px_rgba(20,56,110,0.13)] backdrop-blur-[10px] transition-[transform,box-shadow] duration-200 hover:shadow-[0_20px_45px_rgba(20,56,110,0.18)] hover:[animation-play-state:paused] motion-safe:[animation:heroFromTop_0.65s_cubic-bezier(0.22,1,0.36,1)_0.35s_both,heroFloat_4.6s_ease-in-out_1.05s_infinite] md:-right-[8px]">
                        <span class="grid h-[28px] w-[28px] shrink-0 place-items-center rounded-[8px] bg-brand text-[12px] text-white">
                            <i class="fa-solid fa-briefcase"></i>
                        </span>
                        <b class="block text-[12px] leading-[1.2] text-[#183052]">{{ $stats['jobs'] }}+ New Jobs Today</b>
                    </div>

                    {{-- Floating Pill: Match Score (Bottom-Left) --}}
                    <div class="absolute bottom-[64px] left-0 z-[3] flex items-center gap-[9px] rounded-[12px] border border-[#e8eff9] bg-white/95 px-[14px] py-[10px] shadow-[0_16px_40px_rgba(20,56,110,0.13)] backdrop-blur-[10px] transition-[transform,box-shadow] duration-200 hover:shadow-[0_20px_45px_rgba(20,56,110,0.18)] hover:[animation-play-state:paused] motion-safe:[animation:heroFromBottom_0.65s_cubic-bezier(0.22,1,0.36,1)_0.45s_both,heroFloat_5.4s_ease-in-out_1.15s_infinite] md:-left-[10px]">
                        <span class="grid h-[28px] w-[28px] shrink-0 place-items-center rounded-[8px] bg-brand-soft text-[12px] text-brand">
                            <i class="fa-solid fa-circle-check"></i>
                        </span>
                        <div>
                            <b class="block text-[12px] leading-[1.2] text-[#183052]">Match Score: 98%</b>
                            <small class="mt-[2px] block text-[10px] text-[#7c8b9e]">{{ $featuredJob->CATEGORY ?? 'Software Engineer' }}</small>
                        </div>
                    </div>

                    {{-- Floating Pill: Interview Scheduled (Bottom-Right) --}}
                    <div class="absolute bottom-[24px] right-0 z-[3] flex items-center gap-[9px] rounded-[12px] border border-[#e8eff9] bg-white/95 px-[14px] py-[10px] shadow-[0_16px_40px_rgba(20,56,110,0.13)] backdrop-blur-[10px] transition-[transform,box-shadow] duration-200 hover:shadow-[0_20px_45px_rgba(20,56,110,0.18)] hover:[animation-play-state:paused] motion-safe:[animation:heroFromRight_0.65s_cubic-bezier(0.22,1,0.36,1)_0.55s_both,heroFloat_4.8s_ease-in-out_1.25s_infinite]">
                        <span class="grid h-[28px] w-[28px] shrink-0 place-items-center rounded-[8px] bg-brand-soft text-[12px] text-brand">
                            <i class="fa-regular fa-calendar-check"></i>
                        </span>
                        <b class="block text-[12px] leading-[1.2] text-[#183052]">Interview Scheduled</b>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>