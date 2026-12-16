@if ($hiringCompanies->isNotEmpty())
@php
    $monogramPalettes = [
        'bg-gradient-to-br from-[#1769e8] to-[#0d54c7] text-white',
        'bg-gradient-to-br from-[#0ea5e9] to-[#0369a1] text-white',
        'bg-gradient-to-br from-[#6366f1] to-[#4338ca] text-white',
        'bg-gradient-to-br from-[#10b981] to-[#047857] text-white',
        'bg-gradient-to-br from-[#f59e0b] to-[#d97706] text-white',
        'bg-gradient-to-br from-[#ec4899] to-[#be185d] text-white',
    ];

    $repeatCount = max(1, (int) ceil(8 / $hiringCompanies->count()));
    $marqueeItems = collect();
    for ($i = 0; $i < $repeatCount; $i++) {
        $marqueeItems = $marqueeItems->concat($hiringCompanies);
    }

    $industryList = isset($categories) ? $categories->take(4) : collect();
@endphp

<section class="relative overflow-hidden border-y border-[#e2ebf7] bg-[linear-gradient(180deg,#eef5ff_0%,#f7faff_52%,#eef4fc_100%)] py-12 sm:py-14">
    {{-- Subtle architectural grid & soft glow background --}}
    <div aria-hidden="true"
         class="pointer-events-none absolute inset-0 opacity-60 [background-image:linear-gradient(to_right,rgba(23,105,232,0.045)_1px,transparent_1px),linear-gradient(to_bottom,rgba(23,105,232,0.045)_1px,transparent_1px)] [background-size:64px_64px]"></div>
    <div aria-hidden="true"
         class="pointer-events-none absolute left-1/2 top-0 h-64 w-[680px] -translate-x-1/2 rounded-full bg-[radial-gradient(circle,rgba(23,105,232,0.10)_0%,rgba(23,105,232,0)_70%)] blur-2xl"></div>

    <div class="container relative z-10">
        {{-- Centered Header (Reference Style) --}}
        <div class="mb-7 flex flex-col items-center justify-center text-center">
            <div class="inline-flex items-center gap-2 rounded-full border border-[#dce6f7] bg-white/95 px-3.5 py-1.5 text-[10.5px] font-extrabold uppercase tracking-[1.4px] text-[#152b4b] shadow-[0_8px_22px_rgba(23,105,232,0.08)]">
                <i class="fa-solid fa-fire text-amber-500"></i>
                <span>Actively Hiring</span>
                <span class="rounded-full bg-[#eaf2ff] px-2 py-0.5 text-[10px] font-extrabold text-brand">
                    {{ $hiringCompanies->count() }} {{ \Illuminate\Support\Str::plural('Company', $hiringCompanies->count()) }}
                </span>
            </div>

            <h2 class="mt-3.5 font-head text-2xl font-extrabold tracking-tight text-[#112340] sm:text-3xl">
                Top Employers Actively Hiring
            </h2>
            <p class="mt-1.5 max-w-xl text-xs font-medium text-[#60728b] sm:text-sm">
                Explore leading organizations with live vacancies open right now
            </p>

            {{-- Industry / View All Pill Bar --}}
            <div class="mt-4 flex flex-wrap items-center justify-center gap-1.5 rounded-full border border-[#dce6f7] bg-white/85 px-4 py-1.5 text-[11px] font-semibold text-[#5a6b84] shadow-xs backdrop-blur-xs">
                <a href="{{ route('companies.index') }}" class="font-bold text-[#152b4b] transition hover:text-brand">
                    All Industries
                </a>
                @foreach ($industryList as $cat)
                    <span class="text-slate-300">•</span>
                    <a href="{{ route('jobs.index', ['category' => $cat->CATEGORY]) }}" class="transition hover:text-brand">
                        {{ $cat->CATEGORY }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Single-Row Moving Marquee (Cardless Items, Full Color, Pause on Hover) --}}
    <div class="hiring-marquee relative z-10 w-full overflow-hidden py-3 [mask-image:linear-gradient(to_right,transparent_0%,#000_7%,#000_93%,transparent_100%)] [-webkit-mask-image:linear-gradient(to_right,transparent_0%,#000_7%,#000_93%,transparent_100%)]">
        <div class="hiring-track flex w-max items-center gap-8 sm:gap-11">
            @foreach (['first', 'duplicate'] as $pass)
                @foreach ($marqueeItems as $company)
                    @php
                        $words = preg_split('/\s+/', trim((string) $company->COMPANYNAME), -1, PREG_SPLIT_NO_EMPTY);
                        if (count($words) >= 2) {
                            $initials = mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
                        } else {
                            $initials = mb_strtoupper(mb_substr($words[0] ?? 'C', 0, 2));
                        }
                        $palette = $monogramPalettes[$company->COMPANYID % count($monogramPalettes)];
                    @endphp

                    <a href="{{ route('companies.show', $company) }}"
                       class="group flex w-[148px] shrink-0 flex-col items-center text-center transition-all duration-300 hover:-translate-y-1"
                       @if ($pass === 'duplicate') aria-hidden="true" tabindex="-1" @endif>
                        <span class="grid h-13 w-13 place-items-center overflow-hidden rounded-2xl border border-[#e3ebf7] bg-white shadow-[0_6px_16px_rgba(17,35,64,0.06)] transition-all duration-300 group-hover:scale-105 group-hover:border-[#bfd6fb] group-hover:shadow-[0_12px_26px_rgba(23,105,232,0.14)]">
                            @if (!empty($company->COMPANYLOGO))
                                <img src="{{ asset($company->COMPANYLOGO) }}"
                                     alt="{{ $company->COMPANYNAME }}"
                                     class="h-full w-full object-contain p-1.5">
                            @else
                                <span class="grid h-full w-full place-items-center font-head text-xs font-extrabold tracking-tight {{ $palette }}">
                                    {{ $initials }}
                                </span>
                            @endif
                        </span>

                        <span class="mt-2.5 block w-full truncate font-head text-[13.5px] font-bold text-[#152b4b] transition-colors group-hover:text-brand">
                            {{ $company->COMPANYNAME }}
                        </span>

                        <span class="mt-0.5 inline-flex items-center justify-center gap-1.5 text-[11px] font-medium text-[#6f7f96]">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            {{ $company->jobs_count }} {{ \Illuminate\Support\Str::plural('open role', $company->jobs_count) }}
                        </span>
                    </a>
                @endforeach
            @endforeach
        </div>
    </div>
</section>
@endif
