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
    $marqueeItems=$marqueeItems->concat($hiringCompanies);
    }
    @endphp

    <section class="relative overflow-hidden border-b border-[#e8eff8] bg-[linear-gradient(180deg,#f5f9ff_0%,#ffffff_100%)] py-9">
        <div class="container">
            <div class="mb-5 flex flex-col items-center justify-center gap-2 text-center">
                <div class="inline-flex items-center gap-2 rounded-full border border-[#dbe7ff] bg-white px-3.5 py-1 text-[10px] font-extrabold uppercase tracking-[1.5px] text-brand shadow-[0_4px_14px_rgba(23,105,232,0.06)]">
                    <span>Actively Hiring Employers</span>
                    <span class="rounded-full bg-brand-soft px-1.5 py-0.5 text-[9px] text-brand">
                        {{ $hiringCompanies->count() }}
                    </span>
                </div>
                <p class="m-0 text-xs font-medium text-[#6f7f96]">
                    Explore organizations with live vacancies open right now
                </p>
            </div>
        </div>

        <div class="hiring-marquee relative w-full overflow-hidden py-2 [mask-image:linear-gradient(to_right,transparent_0%,#000_8%,#000_92%,transparent_100%)] [-webkit-mask-image:linear-gradient(to_right,transparent_0%,#000_8%,#000_92%,transparent_100%)]">
            <div class="hiring-track flex w-max items-center gap-5">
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
                    class="group flex shrink-0 items-center gap-3 rounded-2xl border border-[#e3ebf6]/75 bg-white/75 px-4 py-2.5 grayscale opacity-75 transition-all duration-300 hover:-translate-y-0.5 hover:border-white hover:bg-white hover:opacity-100 hover:grayscale-0 hover:ring-2 hover:ring-brand/15 hover:shadow-[0_14px_30px_rgba(19,43,80,0.10)]"
                    @if ($pass==='duplicate' ) aria-hidden="true" tabindex="-1" @endif>
                    <span class="grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-xl border border-[#e8eff8] bg-white shadow-xs transition-transform duration-300 group-hover:scale-105">
                        @if (!empty($company->COMPANYLOGO))
                        <img src="{{ asset($company->COMPANYLOGO) }}"
                            alt="{{ $company->COMPANYNAME }}"
                            class="h-full w-full object-contain p-1">
                        @else
                        <span class="grid h-full w-full place-items-center font-head text-xs font-extrabold tracking-tight {{ $palette }}">
                            {{ $initials }}
                        </span>
                        @endif
                    </span>

                    <span class="min-w-0 pr-1 text-left">
                        <span class="block max-w-[165px] truncate font-head text-[13px] font-bold text-[#172e50] transition-colors group-hover:text-brand">
                            {{ $company->COMPANYNAME }}
                        </span>
                        <span class="mt-0.5 inline-flex items-center gap-1 text-[10px] font-semibold text-[#7d8ca1]">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            {{ $company->jobs_count }} {{ \Illuminate\Support\Str::plural('open role', $company->jobs_count) }}
                        </span>
                    </span>
                </a>
                @endforeach
                @endforeach
            </div>
        </div>
    </section>
    @endif