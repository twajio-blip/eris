<section class="bg-[#f8faff] pb-[60px] pt-[25px] md:pb-[85px]">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @php
            $featuredJob = $latestJobs->first();
        @endphp

        <div class="relative overflow-hidden rounded-[22px] bg-[linear-gradient(115deg,#103ea8_0%,#1553cb_46%,#0c235c_100%)] px-6 py-[30px] text-white shadow-[0_24px_60px_rgba(12,35,92,0.22)] md:p-[38px] lg:px-[48px] lg:py-[44px]">
            {{-- Background Grid & Glow Orb --}}
            <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.06)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.06)_1px,transparent_1px)] bg-[size:36px_36px] [mask-image:linear-gradient(to_left,#000_15%,transparent_65%)] [-webkit-mask-image:linear-gradient(to_left,#000_15%,transparent_65%)]"></div>
            <div class="pointer-events-none absolute -top-[60px] right-[6%] h-[340px] w-[340px] rounded-full bg-[radial-gradient(circle,rgba(96,185,255,0.35),transparent_70%)]"></div>

            <div class="relative z-[2] grid grid-cols-1 items-center gap-y-8 lg:grid-cols-12 lg:gap-x-8">
                {{-- Left Column: Copy & Buttons --}}
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center rounded-full border border-white/20 bg-white/[0.12] px-[14px] py-[6px] text-[10px] font-extrabold tracking-[1.4px] text-[#e2eeff]">
                        <i class="fa-solid fa-bolt mr-1.5 text-amber-400"></i> START APPLYING TODAY
                    </div>

                    <h2 class="mb-3 mt-4 font-head text-[clamp(28px,3.3vw,40px)] font-extrabold leading-[1.18] tracking-[-1.4px]">
                        Ready to land your <span class="text-[#5ee0ff]">next role?</span>
                    </h2>

                    <p class="mb-6 max-w-[470px] text-[14px] leading-[1.7] text-[#cde0ff]">
                        Explore all open vacancies or run an advanced search by company, function, or job title.
                    </p>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('jobs.index') }}"
                           class="inline-flex min-w-[160px] items-center justify-center rounded-[10px] bg-white px-[22px] py-[11px] text-[13px] font-bold text-[#102447] transition hover:bg-[#eef5ff] lg:min-w-0">
                            Browse All Jobs <i class="fa-solid fa-arrow-right ml-1.5"></i>
                        </a>
                        <a href="{{ route('jobs.search') }}"
                           class="inline-flex min-w-[160px] items-center justify-center rounded-[10px] border border-white/25 bg-white/[0.12] px-[22px] py-[11px] text-[13px] font-semibold text-white backdrop-blur-[8px] transition hover:bg-white/20 lg:min-w-0">
                            Advanced Search
                        </a>
                    </div>
                </div>

                {{-- Right Column: Visual & Glassmorphic Badges --}}
                <div class="lg:col-span-5">
                    <div class="relative flex min-h-[250px] items-center justify-center">
                        {{-- Orbit Ring --}}
                        <div class="pointer-events-none absolute h-[185px] w-[290px] -rotate-[18deg] rounded-full border-2 border-[#76d6ff]/45"></div>

                        {{-- Portrait --}}
                        <div class="relative z-[2] h-[205px] w-[205px] rounded-full bg-gradient-to-br from-[#76e0ff]/90 to-white/35 p-[5px] shadow-[0_18px_45px_rgba(8,24,64,0.45)]">
                            <img src="{{ asset('assets/images/cta-portrait.jpg') }}"
                                 alt="Candidate reviewing job matches on ERIS"
                                 class="block h-full w-full rounded-full object-cover">
                        </div>

                        {{-- Glass Card: Featured Job (Top-Left) --}}
                        <div class="absolute -left-[10px] top-[18px] z-[3] w-[225px] rounded-[12px] border border-white/[0.24] bg-white/[0.14] px-3 py-2.5 text-white shadow-[0_12px_30px_rgba(8,22,58,0.28)] backdrop-blur-[12px]">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <b class="block text-[11px] leading-[1.25]">
                                        {{ \Illuminate\Support\Str::limit($featuredJob->OCCUPATIONTITLE ?? 'Senior Product Designer', 24) }}
                                    </b>
                                    <small class="block text-[9px] text-[#cde0ff]">
                                        {{ $featuredJob ? number_format($featuredJob->SALARIES, 0) . ' · ' . $featuredJob->CATEGORY : 'Remote · $135k+' }}
                                    </small>
                                </div>
                                <a href="{{ $featuredJob ? route('jobs.show', $featuredJob) : route('jobs.index') }}"
                                   class="shrink-0 rounded-[7px] bg-white px-2.5 py-1 text-[10px] font-bold text-[#102447] transition hover:bg-[#eef5ff]">
                                    Apply
                                </a>
                            </div>
                        </div>

                        {{-- Glass Pill: Active Jobs (Bottom-Left) --}}
                        <div class="absolute bottom-[22px] left-[6px] z-[3] flex items-center gap-2 rounded-[12px] border border-white/[0.24] bg-white/[0.14] px-[13px] py-2 text-[11px] font-bold text-white shadow-[0_12px_30px_rgba(8,22,58,0.28)] backdrop-blur-[12px]">
                            <i class="fa-solid fa-briefcase text-sky-300"></i>
                            <span>{{ $stats['jobs'] }}+ Active Jobs</span>
                        </div>

                        {{-- Glass Pill: Role & Status (Top-Right) --}}
                        <div class="absolute right-0 top-[44px] z-[3] rounded-[12px] border border-white/[0.24] bg-white/[0.14] px-3 py-2 text-white shadow-[0_12px_30px_rgba(8,22,58,0.28)] backdrop-blur-[12px]">
                            <b class="block text-[11px] leading-[1.25]">{{ $featuredJob->CATEGORY ?? 'Software Engineer' }}</b>
                            <small class="block text-[9px] text-[#cde0ff]">{{ $featuredJob->JOBSTATUS ?? 'Full-time' }}</small>
                        </div>

                        {{-- Glass Pill: Match Score (Bottom-Right) --}}
                        <div class="absolute bottom-[18px] right-3 z-[3] flex items-center gap-2 rounded-[12px] border border-white/[0.24] bg-white/[0.14] px-3 py-2 text-white shadow-[0_12px_30px_rgba(8,22,58,0.28)] backdrop-blur-[12px]">
                            <span class="grid h-6 w-6 place-items-center rounded-full border border-emerald-400 bg-emerald-500/[0.22] text-[11px] text-emerald-300">
                                <i class="fa-solid fa-check"></i>
                            </span>
                            <div>
                                <small class="block text-[9px] text-[#cde0ff]">Match Score</small>
                                <b class="block text-[14px] leading-none">98%</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>